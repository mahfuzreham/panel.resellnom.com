<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class InvoiceItem extends Model
{
    protected $fillable = ['invoice_id','description','quantity','unit_price','line_total'];
    protected function casts(): array { return ['unit_price'=>'decimal:2','line_total'=>'decimal:2']; }
}
