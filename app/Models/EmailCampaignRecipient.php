<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCampaignRecipient extends Model
{
    protected $fillable = ['email_campaign_id','user_id','email','status','error_message','sent_at'];

    protected function casts(): array
    {
        return ['sent_at'=>'datetime'];
    }
}
