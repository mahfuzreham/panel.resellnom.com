<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendMarketingEmail;
use App\Models\EmailCampaign;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $audienceCount = User::whereIn('role',['client','reseller'])->where('status','active')->where('marketing_opt_in',true)->whereNotNull('marketing_unsubscribe_token')->count();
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
        abort_unless($campaign->status === 'draft', 422, 'Only draft campaigns can be queued.');
        $recipients = User::whereIn('role',['client','reseller'])
            ->where('status','active')->where('marketing_opt_in',true)
            ->whereNotNull('marketing_unsubscribe_token')->orderBy('id');

        $count = (clone $recipients)->count();
        abort_if($count === 0, 422, 'No active clients have opted in to marketing emails.');
        abort_unless(config('queue.default') !== 'sync', 422, 'Queue connection is set to sync. Set QUEUE_CONNECTION=database and run a queue worker before sending.');

        DB::transaction(function () use ($campaign, $recipients, $count): void {
            $campaign->update([
                'status'=>'queued','recipient_count'=>$count,'queued_count'=>$count,
                'sent_count'=>0,'failed_count'=>0,'sent_at'=>null,'completed_at'=>null,
            ]);

            $recipients->chunkById(200, function ($users) use ($campaign): void {
                foreach ($users as $user) {
                    DB::table('email_campaign_recipients')->insertOrIgnore([
                        'email_campaign_id'=>$campaign->id,
                        'user_id'=>$user->id,
                        'email'=>$user->email,
                        'status'=>'queued',
                        'created_at'=>now(),
                        'updated_at'=>now(),
                    ]);
                }
            });

            DB::table('email_campaign_recipients')
                ->where('email_campaign_id',$campaign->id)
                ->where('status','queued')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use ($campaign): void {
                    foreach ($rows as $row) {
                        SendMarketingEmail::dispatch($campaign->id, (int)$row->user_id)->onQueue('emails');
                    }
                });
        });

        return back()->with('status',"Campaign queued for {$count} opted-in recipients. Keep the email queue worker running to deliver messages.");
    }

    public function unsubscribe(string $token): View
    {
        $user = User::where('marketing_unsubscribe_token',$token)->firstOrFail();
        $user->forceFill(['marketing_opt_in'=>false,'marketing_unsubscribe_token'=>null])->save();
        return view('email.unsubscribed');
    }
}
