<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'total',
        'status',
        'notes',
        'payment_proof',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total'   => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Generate a unique order number.
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'TLO-' . date('Ymd');
        $last   = static::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('order_number');

        $sequence = 1;
        if ($last) {
            $sequence = (int) substr($last, strlen($prefix)) + 1;
        }

        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve payment proof URL even when public/storage symlink is absent.
     */
    public function getPaymentProofUrlAttribute(): ?string
    {
        if (empty($this->payment_proof)) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $this->payment_proof), '/');

        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        if (Storage::disk('public')->exists($path)) {
            return route('media.serve', ['path' => $path]);
        }

        return asset('storage/' . $path);
    }
}
