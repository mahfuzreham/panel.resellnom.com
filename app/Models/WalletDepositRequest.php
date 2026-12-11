<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WalletDepositRequest extends Model { protected $fillable=['user_id','amount','currency','payment_method','sender_account','transaction_reference','status','admin_note','reviewed_by','reviewed_at']; protected function casts():array{return ['amount'=>'decimal:2','reviewed_at'=>'datetime'];} public function user(){return $this->belongsTo(User::class);} }