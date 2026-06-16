<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'order_type',
        'table_number',
        'phone',
        'location',
        'notes',
        'cart',
        'total',
        'total_price',
        'status',
    ];

    protected $casts = [
        'cart' => 'array',
        'total' => 'integer',
        'total_price' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getCartAttribute(string $value): array
    {
        return json_decode($value, true) ?? [];
    }

    public function setCartAttribute(array|string $value): void
    {
        $this->attributes['cart'] = is_string($value) ? $value : json_encode($value);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
