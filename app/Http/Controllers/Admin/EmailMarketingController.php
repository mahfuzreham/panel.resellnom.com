<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailCampaign;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class EmailMarketingController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->guard($request);
        $campaigns = EmailCampaign::latest()->paginate(15);
        $audienceCount = User::whereIn('role',['client','reseller'])->where('status','active')->where('marketing_opt_in',true)->count();
        return view('admin.email-marketing.index', compact('campaigns','audienceCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guard($request);
        $data = $request->validate([
            'name'=>['required','string','max:160'],
            'subject'=>['required','string','max:255'],
            'body_html'=>['required','string','max:100000'],
        ]);
        $data['created_by'] = $request->user()->id;
        EmailCampaign::create($data);
        return redirect()->route('admin.email-marketing.index')->with('status','Email campaign saved as draft.');
    }

    public function test(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        $this->guard($request);
        $data = $request->validate(['test_email'=>['required','email','max:255']]);
        CompanySettingsController::applyMailConfig();
        try {
            Mail::html($campaign->body_html, function ($message) use ($data, $campaign): void {
                $message->to($data['test_email'])->subject('[TEST] '.$campaign->subject);
            });
            return back()->with('status','Test campaign email sent to '.$data['test_email'].'.');
        } catch (Throwable $e) {
            return back()->withErrors(['campaign'=>'Test email failed: '.mb_substr($e->getMessage(),0,500)]);
        }
    }

    public function send(Request $request, EmailCampaign $campaign): RedirectResponse
    {
        $this->guard($request);
        abort_unless($campaign->status === 'draft', 422, 'Only draft campaigns can be sent.');
        $recipients = User::whereIn('role',['client','reseller'])
            ->where('status','active')->where('marketing_opt_in',true)
            ->whereNotNull('marketing_unsubscribe_token')->orderBy('id');

        $count = (clone $recipients)->count();
        abort_if($count === 0, 422, 'No active clients have opted in to marketing emails.');
        abort_if($count > 500, 422, 'This campaign has more than 500 opted-in recipients. Split the audience before sending.');

        CompanySettingsController::applyMailConfig();
        $sent = 0; $failed = 0;
        $companyName = PlatformSetting::where('key','company.name')->value('value') ?: config('app.name');
        $recipients->chunkById(50, function ($users) use ($campaign, &$sent, &$failed, $companyName): void {
            foreach ($users as $user) {
                $unsubscribe = route('email.unsubscribe', ['token'=>$user->marketing_unsubscribe_token]);
                $html = $campaign->body_html
                    . '<hr><p style="font-size:12px;color:#666">You receive this message because you opted in to updates from '.e($companyName).'. '
                    . '<a href="'.e($unsubscribe).'">Unsubscribe</a></p>';
                try {
                    Mail::html($html, function ($message) use ($user, $campaign): void {
                        $message->to($user->email, $user->name)->subject($campaign->subject);
                    });
                    $sent++;
                } catch (Throwable) {
                    $failed++;
                }
            }
        });
        $campaign->update([
            'status'=>$failed > 0 && $sent === 0 ? 'failed' : 'sent',
            'recipient_count'=>$count,'sent_count'=>$sent,'failed_count'=>$failed,'sent_at'=>now(),
        ]);
        return back()->with('status',"Campaign processed: {$sent} sent, {$failed} failed. Only opted-in active clients were included.");
    }

    public function unsubscribe(string $token): View
    {
        $user = User::where('marketing_unsubscribe_token',$token)->firstOrFail();
        $user->forceFill(['marketing_opt_in'=>false,'marketing_unsubscribe_token'=>null])->save();
        return view('email.unsubscribed');
    }
}
