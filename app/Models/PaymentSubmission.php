<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class PaymentSubmission extends Model
{
    protected $fillable = ['transaction_id','proof_path','review_status','reviewed_by','reviewed_at','review_note'];
    protected function casts(): array { return ['reviewed_at' => 'datetime']; }
    public function transaction() { return $this->belongsTo(Transaction::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
}
