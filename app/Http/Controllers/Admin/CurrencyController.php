<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\CurrencyManager;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CurrencyController extends Controller {
 private function guard(Request $r):void{abort_unless($r->user()->role==='admin',403);}
 public function index(Request $r,CurrencyManager $c):View{$this->guard($r);return view('admin.currencies.index',['config'=>$c->all()]);}
 public function update(Request $r,CurrencyManager $c):RedirectResponse{$this->guard($r);$d=$r->validate(['currencies'=>'required|array','currencies.*.name'=>'required|string|max:80','currencies.*.symbol'=>'required|string|max:8','currencies.*.rate'=>'required|numeric|gt:0|max:100000000','currencies.*.enabled'=>'nullable|boolean','country_map'=>'nullable|array','country_map.*'=>'required|string|size:3']);$cfg=['currencies'=>[],'country_map'=>$d['country_map']??['BD'=>'BDT']];foreach($d['currencies'] as $code=>$v){abort_unless(preg_match('/^[A-Z]{3}$/',$code),422,'Invalid currency code');$cfg['currencies'][$code]=['name'=>$v['name'],'symbol'=>$v['symbol'],'rate'=>(float)$v['rate'],'enabled'=>isset($v['enabled'])];}abort_unless(isset($cfg['currencies']['USD'])&&(float)$cfg['currencies']['USD']['rate']===1.0,422,'USD must remain base rate 1');$cfg['currencies']['USD']['enabled']=true;$c->save($cfg);return back()->with('status','Currency settings saved.');}
}