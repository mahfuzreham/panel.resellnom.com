<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ClientDomain extends Model { protected $fillable=['user_id','service_id','domain','registrar','status','registered_at','expires_at','nameserver1','nameserver2','auto_renew']; protected function casts():array{return ['registered_at'=>'date','expires_at'=>'date','auto_renew'=>'boolean'];} public function user(){return $this->belongsTo(User::class);} public function service(){return $this->belongsTo(Service::class);} }