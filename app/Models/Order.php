<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address_line1',
        'address_line2',
        'city',
        'county',
        'postal_code',
        'country',
        'total_amount',
        'shipping_cost',
        'tax',
        'tax_rate',
        'discount',
        'grand_total',
        'currency',
        'payment_method',
        'payment_status',
        'card_last_four',
        'card_brand',
        'delivery_method',
        'tracking_number',
        'estimated_delivery',
        'tracking_url',
        'status',
        'notes',
    ];

    protected $casts = [
        'estimated_delivery' => 'datetime',
        'total_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}