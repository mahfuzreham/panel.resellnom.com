<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AffiliateReferral extends Model { protected $fillable=['affiliate_id','referred_user_id','source']; public function affiliate(){return $this->belongsTo(AffiliateProfile::class,'affiliate_id');} public function user(){return $this->belongsTo(User::class,'referred_user_id');} }