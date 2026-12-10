<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PlatformSetting extends Model {
 protected $table='platform_settings'; protected $primaryKey='key'; public $incrementing=false; protected $keyType='string'; protected $fillable=['key','value','is_secret'];
}