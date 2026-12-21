<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CashierOrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * Check admin authorization.
     */
    private function checkAdmin(): void
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Akses khusus Administrator Roemah Roti.');
        }
    }

    /**
     * Display a listing of the products with filters, search, and stats.
     */
    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = trim($request->query('search', ''));
        $categoryId = $request->query('category_id');
        $status = $request->query('status', 'all');
        $sortBy = $request->query('sort_by', 'latest');

        $query = Product::with('category');

        // Search by product name or description
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        // Filter by status
        if ($status === 'available') {
            $query->where('is_available', true)->where('stock', '>', 0);
        } elseif ($status === 'low_stock') {
            $query->where('stock', '<=', 10)->where('stock', '>', 0);
        } elseif ($status === 'critical_stock') {
            $query->where('stock', '<=', 5)->where('stock', '>', 0);
        } elseif ($status === 'out_of_stock') {
            $query->where(function ($q) {
                $q->where('stock', '<=', 0)->orWhere('is_available', false);
            });
        }

        // Sorting
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stock', 'asc');
                break;
            case 'stock_desc':
                $query->orderBy('stock', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('updated_at', 'desc')->orderBy('id', 'desc');
                break;
        }

        $products = $query->paginate(10)->withQueryString();

        // Summary Stats
        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_available', true)->where('stock', '>', 0)->count(),
            'low_stock' => Product::where('stock', '<=', 10)->where('stock', '>', 0)->count(),
            'critical_stock' => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->orWhere('is_available', false)->count(),
            'categories_count' => Category::count(),
        ];

        $categories = Category::orderBy('name')->get();

        $filters = [
            'search' => $search,
            'category_id' => $categoryId,
            'status' => $status,
            'sort_by' => $sortBy,
        ];

        return view('admins.products.index', compact('products', 'categories', 'stats', 'filters'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $this->checkAdmin();

        $categories = Category::orderBy('name')->get();
        return view('admins.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'nullable',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori produk yang dipilih tidak valid.',
            'price.required' => 'Harga jual wajib diisi.',
            'price.numeric' => 'Harga jual harus berupa angka.',
            'price.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'image.image' => 'Berkas gambar harus berupa file foto.',
            'image.mimes' => 'Format gambar yang diperbolehkan adalah JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $isAvailable = $request->boolean('is_available', true);

        $data = [
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'is_available' => $isAvailable,
        ];

        if (Schema::hasColumn('products', 'slug')) {
            $data['slug'] = $this->generateUniqueSlug($validated['name']);
        }

        if (Schema::hasColumn('products', 'is_active')) {
            $data['is_active'] = $isAvailable;
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan ke katalog Roemah Roti!');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $this->checkAdmin();

        $product->load('category');

        // Total sold from cashier orders if exists
        $totalSold = 0;
        try {
            $totalSold = CashierOrderItem::where('product_id', $product->id)->sum('quantity');
        } catch (\Exception $e) {
            $totalSold = 0;
        }

        return view('admins.products.show', compact('product', 'totalSold'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $this->checkAdmin();

        $categories = Category::orderBy('name')->get();
        return view('admins.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'nullable',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori produk yang dipilih tidak valid.',
            'price.required' => 'Harga jual wajib diisi.',
            'price.numeric' => 'Harga jual harus berupa angka.',
            'price.min' => 'Harga jual tidak boleh kurang dari 0.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'image.image' => 'Berkas gambar harus berupa file foto.',
            'image.mimes' => 'Format gambar yang diperbolehkan adalah JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $isAvailable = $request->boolean('is_available');

        $data = [
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'is_available' => $isAvailable,
        ];

        if (Schema::hasColumn('products', 'slug') && (empty($product->slug) || $product->name !== $validated['name'])) {
            $data['slug'] = $this->generateUniqueSlug($validated['name'], $product->id);
        }

        if (Schema::hasColumn('products', 'is_active')) {
            $data['is_active'] = $isAvailable;
        }

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->deleteStoredImage($product->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($product->image);
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Detail produk "' . $product->name . '" berhasil diperbarui!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $this->checkAdmin();

        $productName = $product->name;

        // Delete image file if exists in storage
        $this->deleteStoredImage($product->image);

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $productName . '" berhasil dihapus dari katalog!');
    }

    /**
     * Quick toggle product availability status.
     */
    public function toggleStatus(Product $product)
    {
        $this->checkAdmin();

        $product->is_available = !$product->is_available;
        if (Schema::hasColumn('products', 'is_active')) {
            $product->is_active = $product->is_available;
        }
        $product->save();

        $statusLabel = $product->is_available ? 'Aktif / Tersedia' : 'Nonaktif / Habis Stok';

        return redirect()->back()->with('success', 'Status ketersediaan "' . $product->name . '" diubah menjadi: ' . $statusLabel);
    }

    /**
     * Generate a unique slug for the product.
     */
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'produk-roemah-roti';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Delete a product image from public storage disk without touching legacy public/images assets.
     */
    private function deleteStoredImage(?string $image): void
    {
        if (empty($image)) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $image), '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, 8);
        }

        if ($normalized !== '' && !str_starts_with($normalized, 'images/') && Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
