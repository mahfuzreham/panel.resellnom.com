<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class Invoice extends Model
{
    protected $fillable = ['user_id','order_id','invoice_number','status','issue_date','due_date','subtotal','tax_total','total','paid_total','currency'];
    protected function casts(): array { return ['issue_date'=>'date','due_date'=>'date','subtotal'=>'decimal:2','tax_total'=>'decimal:2','total'=>'decimal:2','paid_total'=>'decimal:2']; }
    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
}
