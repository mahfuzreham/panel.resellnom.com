<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ServerGroup extends Model
{
    protected $fillable = ['name', 'description', 'fill_active'];

    protected function casts(): array
    {
        return ['fill_active' => 'boolean'];
    }

    public function servers(): BelongsToMany
    {
        return $this->belongsToMany(Server::class, 'server_group_server');
    }
}
