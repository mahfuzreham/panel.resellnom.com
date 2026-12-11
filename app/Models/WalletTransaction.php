<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WalletTransaction extends Model { protected $fillable=['wallet_account_id','user_id','type','amount','balance_after','reference','status','description','created_by']; protected function casts():array{return ['amount'=>'decimal:2','balance_after'=>'decimal:2'];} public function account(){return $this->belongsTo(WalletAccount::class,'wallet_account_id');} }