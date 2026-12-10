<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'user_id', 'order_item_id', 'product_id', 'server_id', 'domain',
        'username', 'credentials', 'status', 'recurring_amount', 'currency',
        'billing_cycle', 'next_due_date', 'provisioned_at',
        'provisioning_started_at', 'provisioning_attempts', 'provisioning_error',
    ];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'recurring_amount' => 'decimal:2',
            'next_due_date' => 'date',
            'provisioned_at' => 'datetime',
            'provisioning_started_at' => 'datetime',
            'provisioning_attempts' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
