<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name','adapter','instructions','credentials','currencies','status','sort_order'];

    protected function casts(): array
    {
        return ['credentials' => 'encrypted:array', 'currencies' => 'array'];
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
