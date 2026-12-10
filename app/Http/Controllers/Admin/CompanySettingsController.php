<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class CompanySettingsController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->guard($request);
        $settings = PlatformSetting::whereIn('key', [
            'company.name','company.legal_name','company.email','company.phone','company.website','company.address','company.logo_url',
            'mail.host','mail.port','mail.encryption','mail.username','mail.password','mail.from_address','mail.from_name',
        ])->pluck('value','key')->all();

        $password = $settings['mail.password'] ?? '';
        try { $settings['mail.password'] = $password ? Crypt::decryptString($password) : ''; }
        catch (Throwable) { $settings['mail.password'] = ''; }

        return view('admin.settings.company', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->guard($request);
        $data = $request->validate([
            'company_name' => ['required','string','max:160'],
            'legal_name' => ['nullable','string','max:180'],
            'company_email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:60'],
            'website' => ['nullable','url','max:255'],
            'address' => ['nullable','string','max:2000'],
            'logo_url' => ['nullable','url','max:1000'],
            'mail_host' => ['nullable','string','max:255'],
            'mail_port' => ['nullable','integer','min:1','max:65535'],
            'mail_encryption' => ['nullable','in:tls,ssl,none'],
            'mail_username' => ['nullable','string','max:255'],
            'mail_password' => ['nullable','string','max:1000'],
            'mail_from_address' => ['nullable','email','max:255'],
            'mail_from_name' => ['nullable','string','max:160'],
        ]);

        $map = [
            'company_name'=>'company.name','legal_name'=>'company.legal_name','company_email'=>'company.email',
            'phone'=>'company.phone','website'=>'company.website','address'=>'company.address','logo_url'=>'company.logo_url',
            'mail_host'=>'mail.host','mail_port'=>'mail.port','mail_encryption'=>'mail.encryption',
            'mail_username'=>'mail.username','mail_from_address'=>'mail.from_address','mail_from_name'=>'mail.from_name',
        ];
        foreach ($map as $field=>$key) {
            PlatformSetting::updateOrCreate(['key'=>$key], ['value'=>$data[$field] ?? null,'is_secret'=>false]);
        }
        if (!empty($data['mail_password'])) {
            PlatformSetting::updateOrCreate(['key'=>'mail.password'], ['value'=>Crypt::encryptString($data['mail_password']),'is_secret'=>true]);
        }
        return back()->with('status','Company and SMTP settings saved. Use Test SMTP to verify delivery.');
    }

    public function testMail(Request $request): RedirectResponse
    {
        $this->guard($request);
        $data = $request->validate(['test_email'=>['required','email','max:255']]);
        $this->applyMailConfig();
        try {
            Mail::raw('ResellNom SMTP test message. If you received this email, SMTP is configured correctly.', function ($message) use ($data): void {
                $message->to($data['test_email'])->subject('ResellNom SMTP Test');
            });
            return back()->with('status','SMTP test email sent to '.$data['test_email'].'.');
        } catch (Throwable $e) {
            return back()->withErrors(['smtp'=>'SMTP test failed: '.mb_substr($e->getMessage(),0,500)]);
        }
    }

    public static function applyMailConfig(): void
    {
        $values = PlatformSetting::whereIn('key',['mail.host','mail.port','mail.encryption','mail.username','mail.password','mail.from_address','mail.from_name','company.email','company.name'])->pluck('value','key')->all();
        $password = '';
        try { $password = !empty($values['mail.password']) ? Crypt::decryptString($values['mail.password']) : ''; } catch (Throwable) {}
        config([
            'mail.default'=>'smtp',
            'mail.mailers.smtp.transport'=>'smtp',
            'mail.mailers.smtp.host'=>$values['mail.host'] ?? '',
            'mail.mailers.smtp.port'=>(int)($values['mail.port'] ?? 587),
            'mail.mailers.smtp.scheme'=>($values['mail.encryption'] ?? 'tls') === 'ssl' ? 'smtps' : null,
            'mail.mailers.smtp.username'=>$values['mail.username'] ?? null,
            'mail.mailers.smtp.password'=>$password,
            'mail.from.address'=>$values['mail.from_address'] ?? ($values['company.email'] ?? config('mail.from.address')),
            'mail.from.name'=>$values['mail.from_name'] ?? ($values['company.name'] ?? 'ResellNom'),
        ]);
        app('mail.manager')->purge('smtp');
    }
}
