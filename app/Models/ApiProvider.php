<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiProvider extends Model
{
    protected $fillable = [
        'name','code','service_type','base_url','test_path','auth_type','auth_header',
        'credentials','settings','is_enabled','environment','last_tested_at',
        'last_test_status','last_test_message',
    ];

    protected $hidden = ['credentials'];

    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'settings' => 'array',
            'is_enabled' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }
}
