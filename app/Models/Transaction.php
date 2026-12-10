<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id','invoice_id','payment_method_id','transaction_id','amount','currency','status','source','gateway_reference','verified_by','verified_at','idempotency_key','notes'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'verified_at' => 'datetime'];
    }

    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function paymentMethod() { return $this->belongsTo(PaymentMethod::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
}
