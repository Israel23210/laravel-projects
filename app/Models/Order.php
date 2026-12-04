<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'email', 'phone', 'address', 'city',
        'postal_code', 'country', 'subtotal', 'status', 'currency', 'payment_reference',
        'paystack_transaction_id', 'payment_status', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['subtotal' => 'integer', 'paid_at' => 'datetime'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
