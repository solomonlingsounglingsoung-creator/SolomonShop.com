<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'voucher_no',

        // Order Information
        'total',
        'total_price',
        'qty',
        'status',
        'order_status',
        'note',

        // Payment Information
        'payment_id',
        'payment_slip',
        'payment_status',

        // Customer Information
        'customer_name',
        'customer_email',
        'phone',
        'address',
    ];

    /**
     * One Order has many Order Items
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * One Order belongs to one User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * One Order belongs to one Payment
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }
}