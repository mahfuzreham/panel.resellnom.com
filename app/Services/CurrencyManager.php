<?php
namespace App\Services;
use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
class CurrencyManager {
 public function all(): array { return Cache::remember('platform.currency.config',300,function(){ $row=PlatformSetting::find('currency_config'); $saved=$row?json_decode((string)$row->value,true):null; $c=is_array($saved)?$saved:[]; $curr=$c['currencies']??['USD'=>['name'=>'US Dollar','symbol'=>'$','rate'=>1,'enabled'=>true],'BDT'=>['name'=>'Bangladeshi Taka','symbol'=>'৳','rate'=>null,'enabled'=>true]]; $curr['USD']=array_merge(['name'=>'US Dollar','symbol'=>'$','rate'=>1,'enabled'=>true],$curr['USD']??[]); return ['main'=>'USD','currencies'=>$curr,'country_map'=>$c['country_map']??['BD'=>'BDT']]; }); }
 public function enabled(): array { return array_filter($this->all()['currencies'],fn($c)=>($c['enabled']??true)&&is_numeric($c['rate']??null)&&(float)$c['rate']>0); }
 public function forCountry(?string $country): string { $target=$this->all()['country_map'][strtoupper((string)$country)]??'USD'; return isset($this->enabled()[$target])?$target:'USD'; }
 public function convert(string|float $amount,string $from,string $to): string { $c=$this->all()['currencies']; $from=strtoupper($from);$to=strtoupper($to); if(!isset($c[$from],$c[$to])||!is_numeric($c[$from]['rate']??null)||!is_numeric($c[$to]['rate']??null)) throw new RuntimeException('Exchange rate missing for '.$from.' or '.$to.'.'); return number_format(((float)$amount/(float)$c[$from]['rate'])*(float)$c[$to]['rate'],2,'.',''); }
 public function save(array $config): void { PlatformSetting::updateOrCreate(['key'=>'currency_config'],['value'=>json_encode($config,JSON_THROW_ON_ERROR),'is_secret'=>false]); Cache::forget('platform.currency.config'); }
}