<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    private const ADMIN_STATUS_OPTIONS = [
        'menunggu_pengiriman' => ['menunggu_pengiriman', 'terkirim', 'dibatalkan'],
        'terkirim' => ['terkirim'],
        'dibatalkan' => ['dibatalkan'],
    ];

    protected $fillable = [
        'order_number', 'user_id', 'recipient_name', 'total', 'status', 'payment_status', 'shipping_address',
        'phone', 'courier', 'payment_proof',
    ];

    public function adminStatusOptions(?string $paymentStatus = null): array
    {
        if (($paymentStatus ?? $this->payment_status) !== 'berhasil') {
            return $this->status === 'dibatalkan'
                ? ['dibatalkan']
                : ['menunggu_pengiriman', 'dibatalkan'];
        }

        return self::ADMIN_STATUS_OPTIONS[$this->status] ?? [];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof
            ? Storage::disk('public')->url($this->payment_proof)
            : null;
    }
}
