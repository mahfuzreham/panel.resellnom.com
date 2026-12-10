<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Server extends Model
{
    protected $fillable = [
        'name', 'hostname', 'ip_address', 'assigned_ips', 'monthly_cost', 'datacenter', 'max_accounts',
        'nameserver1', 'nameserver2', 'module_name', 'port', 'panel_type', 'username',
        'credentials', 'status', 'last_checked_at', 'last_check_message',
    ];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'port' => 'integer',
            'monthly_cost' => 'decimal:2',
            'max_accounts' => 'integer',
            'last_checked_at' => 'datetime',
        ];
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(ServerGroup::class, 'server_group_server');
    }
}
