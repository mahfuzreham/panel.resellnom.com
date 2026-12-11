<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AffiliateProfile extends Model { protected $fillable=['user_id','referral_code','status','payout_method','payout_account']; public function user(){return $this->belongsTo(User::class);} public function referrals(){return $this->hasMany(AffiliateReferral::class,'affiliate_id');} public function commissions(){return $this->hasMany(AffiliateCommission::class,'affiliate_id');} }