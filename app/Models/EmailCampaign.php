<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCampaign extends Model
{
    protected $fillable = ['name','subject','body_html','status','recipient_count','sent_count','failed_count','created_by','sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
