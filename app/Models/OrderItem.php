<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'description', 'quantity', 'unit_price',
        'setup_fee', 'line_total', 'billing_cycle', 'domain',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'setup_fee' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
