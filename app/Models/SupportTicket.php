<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicket extends Model { protected $fillable=['user_id','ticket_number','subject','department','priority','status','last_reply_at']; protected function casts():array{return ['last_reply_at'=>'datetime'];} public function user(){return $this->belongsTo(User::class);} public function messages(){return $this->hasMany(SupportTicketMessage::class,'ticket_id');} }