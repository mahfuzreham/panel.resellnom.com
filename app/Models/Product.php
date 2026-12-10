<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name', 'type', 'name', 'slug', 'description', 'setup_fee',
        'price', 'currency', 'billing_cycle', 'auto_provision', 'module_name',
        'server_id', 'package_name', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'setup_fee' => 'decimal:2',
            'price' => 'decimal:2',
            'auto_provision' => 'boolean',
        ];
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }
}
