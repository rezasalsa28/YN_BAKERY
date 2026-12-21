<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_available',
        'is_active',
    ];

    protected $appends = [
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'price'        => 'decimal:2',
            'is_available' => 'boolean',
            'is_active'    => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Resolve a stored image path (storage/app/public or legacy public/images) into a public URL.
     */
    public static function resolveImageUrl(?string $image): ?string
    {
        if (empty($image)) {
            return null;
        }

        $normalized = trim(str_replace('\\', '/', $image));

        if ($normalized === '') {
            return null;
        }

        if (
            str_starts_with($normalized, 'http://') ||
            str_starts_with($normalized, 'https://') ||
            str_starts_with($normalized, 'data:')
        ) {
            return $normalized;
        }

        $normalized = ltrim($normalized, '/');

        if (str_starts_with($normalized, 'public/')) {
            $normalized = substr($normalized, 7);
        }

        if (str_starts_with($normalized, 'storage/')) {
            $storageRelative = substr($normalized, 8);
            if ($storageRelative !== '' && Storage::disk('public')->exists($storageRelative)) {
                return file_exists(public_path('storage/' . $storageRelative))
                    ? asset('storage/' . $storageRelative)
                    : url('media/' . $storageRelative);
            }
            if ($storageRelative !== '' && file_exists(public_path($storageRelative))) {
                return asset($storageRelative);
            }
            if ($storageRelative !== '' && file_exists(public_path('images/' . $storageRelative))) {
                return asset('images/' . $storageRelative);
            }
            return null;
        }

        if (str_starts_with($normalized, 'images/')) {
            if (file_exists(public_path($normalized))) {
                return asset($normalized);
            }
            if (Storage::disk('public')->exists($normalized)) {
                return file_exists(public_path('storage/' . $normalized))
                    ? asset('storage/' . $normalized)
                    : url('media/' . $normalized);
            }
            return null;
        }

        // Uploaded files are saved on the 'public' disk (e.g. 'products/filename.jpg')
        if (Storage::disk('public')->exists($normalized)) {
            return file_exists(public_path('storage/' . $normalized))
                ? asset('storage/' . $normalized)
                : url('media/' . $normalized);
        }

        // Legacy fallbacks in public/
        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        if (file_exists(public_path('images/' . $normalized))) {
            return asset('images/' . $normalized);
        }

        if (file_exists(public_path('images/products/' . $normalized))) {
            return asset('images/products/' . $normalized);
        }

        if (Storage::disk('public')->exists('products/' . $normalized)) {
            $rel = 'products/' . $normalized;
            return file_exists(public_path('storage/' . $rel))
                ? asset('storage/' . $rel)
                : url('media/' . $rel);
        }

        return null;
    }

    /**
     * Get the resolved public URL for the product image, whether stored in public/images or storage/.
     */
    public function getImageUrlAttribute(): ?string
    {
        return static::resolveImageUrl($this->image);
    }
}
