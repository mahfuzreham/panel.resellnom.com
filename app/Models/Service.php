<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class Service extends Model
{
    protected $fillable = ['user_id','order_item_id','product_id','server_id','domain','username','credentials','status','recurring_amount','currency','billing_cycle','next_due_date','provisioned_at'];
    protected $hidden = ['credentials'];
    protected function casts(): array { return ['credentials'=>'encrypted','recurring_amount'=>'decimal:2','next_due_date'=>'date','provisioned_at'=>'datetime']; }
}
