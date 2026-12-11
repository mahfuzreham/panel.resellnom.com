<?php

namespace App\Jobs;

use App\Http\Controllers\Admin\CompanySettingsController;
use App\Models\EmailCampaign;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendMarketingEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [60, 300, 900];
    public int $timeout = 60;

    public function __construct(public int $campaignId, public int $recipientId)
    {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        $campaign = EmailCampaign::find($this->campaignId);
        $user = User::find($this->recipientId);
        if (!$campaign || !$user) {
            $this->mark('skipped', 'Campaign or recipient no longer exists.');
            return;
        }

        if (!$user->marketing_opt_in || !$user->marketing_unsubscribe_token || $user->status !== 'active' || !in_array($user->role, ['client','reseller'], true)) {
            $this->mark('skipped', 'Recipient is no longer eligible or has unsubscribed.');
            $this->refreshCampaign();
            return;
        }

        CompanySettingsController::applyMailConfig();
        $companyName = PlatformSetting::where('key','company.name')->value('value') ?: config('app.name');
        $unsubscribe = route('email.unsubscribe', ['token' => $user->marketing_unsubscribe_token]);
        $html = $campaign->body_html
            . '<hr><p style="font-size:12px;color:#666">You receive this message because you opted in to updates from '.e($companyName).'. '
            . '<a href="'.e($unsubscribe).'">Unsubscribe</a></p>';

        try {
            Mail::html($html, function ($message) use ($user, $campaign): void {
                $message->to($user->email, $user->name)->subject($campaign->subject);
            });
            $this->mark('sent');
        } catch (Throwable $e) {
            $this->mark('failed', mb_substr($e->getMessage(), 0, 1000));
            throw $e;
        } finally {
            $this->refreshCampaign();
        }
    }

    public function failed(Throwable $exception): void
    {
        $this->mark('failed', mb_substr($exception->getMessage(), 0, 1000));
        $this->refreshCampaign();
    }

    private function mark(string $status, ?string $error = null): void
    {
        \Illuminate\Support\Facades\DB::table('email_campaign_recipients')
            ->where('email_campaign_id', $this->campaignId)
            ->where('user_id', $this->recipientId)
            ->whereIn('status', ['queued','failed'])
            ->update(['status'=>$status,'error_message'=>$error,'sent_at'=>$status === 'sent' ? now() : null,'updated_at'=>now()]);
    }

    private function refreshCampaign(): void
    {
        $campaign = EmailCampaign::find($this->campaignId);
        if (!$campaign) return;
        $counts = \Illuminate\Support\Facades\DB::table('email_campaign_recipients')
            ->where('email_campaign_id', $this->campaignId)
            ->selectRaw("COUNT(*) as total, SUM(status = 'queued') as queued, SUM(status = 'sent') as sent, SUM(status = 'failed') as failed, SUM(status = 'skipped') as skipped")
            ->first();
        $queued = (int)($counts->queued ?? 0);
        $failed = (int)($counts->failed ?? 0);
        $sent = (int)($counts->sent ?? 0);
        $skipped = (int)($counts->skipped ?? 0);
        $campaign->update([
            'queued_count'=>$queued,
            'sent_count'=>$sent,
            'failed_count'=>$failed,
            'status'=>$queued > 0 ? 'sending' : ($failed > 0 && $sent === 0 ? 'failed' : 'sent'),
            'completed_at'=>$queued === 0 ? now() : null,
        ]);
    }
}
