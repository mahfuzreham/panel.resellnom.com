<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AffiliateCommission extends Model { protected $fillable=['affiliate_id','referred_user_id','invoice_id','amount','currency','status','available_at','paid_at']; protected function casts():array{return ['amount'=>'decimal:2','available_at'=>'datetime','paid_at'=>'datetime'];} public function affiliate(){return $this->belongsTo(AffiliateProfile::class,'affiliate_id');} public function invoice(){return $this->belongsTo(Invoice::class);} }