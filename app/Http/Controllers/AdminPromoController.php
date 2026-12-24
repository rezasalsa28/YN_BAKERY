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
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'        => ['nullable', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $folder = public_path('images/promo');
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($folder, $filename);
            $imagePath = 'images/promo/' . $filename;
        }

        Promo::create([
            'title'            => $validated['title'],
            'description'      => $validated['description'] ?? null,
            'discount_percent' => $validated['discount_percent'],
            'start_date'       => $validated['start_date'] ?? null,
            'end_date'         => $validated['end_date'] ?? null,
            'image'            => $imagePath,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->image) {
            $fullPath = public_path($promo->image);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}