<?php
namespace App\Services;
use App\Models\{AffiliateReferral,AffiliateCommission,Invoice};
class AffiliateCommissionService {
 public function recordForPaidInvoice(Invoice $invoice):void {
  if($invoice->status!=='paid')return;
  $referral=AffiliateReferral::where('referred_user_id',$invoice->user_id)->with('affiliate')->first();
  if(!$referral || !$referral->affiliate || $referral->affiliate->status!=='active')return;
  if(AffiliateCommission::where('affiliate_id',$referral->affiliate_id)->where('invoice_id',$invoice->id)->exists())return;
  $previous=Invoice::where('user_id',$invoice->user_id)->where('status','paid')->where('id','!=',$invoice->id)->exists();
  $rate=$previous?10:50;
  $amount=bcmul((string)$invoice->total,(string)($rate/100),2);
  if(bccomp($amount,'0.00',2)<=0)return;
  AffiliateCommission::create(['affiliate_id'=>$referral->affiliate_id,'referred_user_id'=>$invoice->user_id,'invoice_id'=>$invoice->id,'amount'=>$amount,'currency'=>$invoice->currency,'status'=>'pending','available_at'=>now()->addDays(14)]);
 }
}