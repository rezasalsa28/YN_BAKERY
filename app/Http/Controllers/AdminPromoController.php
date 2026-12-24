<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();

        return view('admins.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admins.promos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'original_price'   => ['nullable', 'numeric', 'min:0'],
            'final_price'      => ['nullable', 'numeric', 'min:0'],
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'        => ['nullable', 'boolean'],
        ]);

        $originalPrice = isset($validated['original_price']) && $validated['original_price'] !== ''
            ? (float) $validated['original_price']
            : null;
        $discountPercent = (float) ($validated['discount_percent'] ?? 0);
        $finalPrice = ($originalPrice !== null && $originalPrice > 0)
            ? round($originalPrice - ($originalPrice * $discountPercent / 100), 2)
            : null;

        $imagePath = $this->uploadPromoImage($request);

        Promo::create([
            'title'            => $validated['title'],
            'description'      => $validated['description'] ?? null,
            'discount_percent' => $discountPercent,
            'original_price'   => $originalPrice,
            'final_price'      => $finalPrice,
            'start_date'       => $validated['start_date'] ?? null,
            'end_date'         => $validated['end_date'] ?? null,
            'image'            => $imagePath,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admins.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'original_price'   => ['nullable', 'numeric', 'min:0'],
            'final_price'      => ['nullable', 'numeric', 'min:0'],
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active'        => ['nullable', 'boolean'],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $originalPrice = isset($validated['original_price']) && $validated['original_price'] !== ''
            ? (float) $validated['original_price']
            : null;
        $discountPercent = (float) ($validated['discount_percent'] ?? 0);
        $finalPrice = ($originalPrice !== null && $originalPrice > 0)
            ? round($originalPrice - ($originalPrice * $discountPercent / 100), 2)
            : null;

        $data = [
            'title'            => $validated['title'],
            'description'      => $validated['description'] ?? null,
            'discount_percent' => $discountPercent,
            'original_price'   => $originalPrice,
            'final_price'      => $finalPrice,
            'start_date'       => $validated['start_date'] ?? null,
            'end_date'         => $validated['end_date'] ?? null,
            'is_active'        => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $this->deletePromoImage($promo->image);
            $data['image'] = $this->uploadPromoImage($request);
        }

        $promo->update($data);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $this->deletePromoImage($promo->image);
        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }

    private function uploadPromoImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $folder = public_path('images/promo');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->move($folder, $filename);

        return 'images/promo/' . $filename;
    }

    private function deletePromoImage(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        $fullPath = public_path($imagePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}