<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    protected $fillable = [
        'name', 'hostname', 'ip_address', 'nameserver1', 'nameserver2', 'module_name', 'port', 'panel_type', 'username',
        'credentials', 'status', 'last_checked_at', 'last_check_message',
    ];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'port' => 'integer',
            'last_checked_at' => 'datetime',
        ];
    }
}
