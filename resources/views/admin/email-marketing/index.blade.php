@extends('layouts.app')
@section('title','Email Marketing')
@section('content')
<style>.em-wrap{max-width:1300px;margin:auto}.em-head{display:flex;justify-content:space-between;align-items:flex-end;gap:15px;margin-bottom:18px}.em-head p{margin:5px 0;color:var(--muted)}.em-grid{display:grid;grid-template-columns:minmax(320px,.9fr) minmax(400px,1.1fr);gap:18px;align-items:start}.em-card{background:var(--surface);border:1px solid var(--border);border-radius:5px;padding:18px}.em-card h2{font-size:17px;border-bottom:2px solid #2581b7;padding-bottom:10px}.em-stat{display:flex;align-items:center;justify-content:space-between;background:var(--surface-2);border:1px solid var(--border);padding:12px;border-radius:4px;margin-bottom:14px}.em-stat strong{font-size:24px}.em-card label{font-weight:700;font-size:12px}.em-card .field{margin:5px 0 13px}.em-actions{display:flex;gap:7px;flex-wrap:wrap}.em-actions form{margin:0}.em-note{font-size:12px;color:var(--muted)}@media(max-width:850px){.em-grid{grid-template-columns:1fr}}@media(max-width:540px){.em-head{align-items:flex-start;flex-direction:column}}</style>
<div class="em-wrap">
 <div class="em-head"><div><div class="server-kicker">Marketing · Communication</div><h1>Email Marketing</h1><p>Create and send announcements to customers who explicitly opted in.</p></div><span class="status">{{ $campaigns->total() }} campaigns</span></div>
 <div class="em-grid">
  <section class="em-card"><h2>Create Campaign</h2><div class="em-stat"><div><div class="em-note">Eligible recipients</div><strong>{{ number_format($audienceCount) }}</strong></div><span class="status status-active">Opt-in only</span></div>
   <form method="post" action="{{ route('admin.email-marketing.store') }}">@csrf
    <label>Campaign Name</label><input class="field" name="name" required maxlength="160" placeholder="December hosting offers">
    <label>Email Subject</label><input class="field" name="subject" required maxlength="255" placeholder="Your subject line">
    <label>Email Body (HTML supported)</label><textarea class="field" name="body_html" rows="12" required placeholder="<h1>Hello!</h1><p>Your announcement...</p>"></textarea>
    <p class="em-note">Campaigns are saved as drafts. Sending is limited to active clients/resellers who checked the marketing consent box. Existing accounts are not opted in automatically. Each email includes an unsubscribe link.</p>
    <button class="btn" type="submit">Save Draft</button>
   </form>
  </section>
  <section class="em-card"><h2>Campaign History</h2>
   <div class="table-responsive"><table class="table"><thead><tr><th>Campaign</th><th>Status</th><th>Recipients</th><th>Sent / Failed</th><th>Action</th></tr></thead><tbody>
   @forelse($campaigns as $campaign)<tr><td><strong>{{ $campaign->name }}</strong><br><small class="muted">{{ $campaign->subject }}</small><br><small class="muted">{{ $campaign->created_at?->format('d M Y H:i') }}</small></td><td><span class="status status-{{ $campaign->status }}">{{ ucfirst($campaign->status) }}</span></td><td>{{ $campaign->recipient_count ?: '—' }}</td><td>{{ $campaign->sent_count }} sent · {{ $campaign->queued_count ?? 0 }} queued · {{ $campaign->failed_count }} failed</td><td>@if($campaign->status==='draft')<form method="post" action="{{ route('admin.email-marketing.test',$campaign) }}" style="display:grid;gap:5px;margin-bottom:7px">@csrf<input class="field" type="email" name="test_email" placeholder="Test email address" required style="min-width:150px"><button class="btn btn-light btn-sm" type="submit">Send Test</button></form><form method="post" action="{{ route('admin.email-marketing.send',$campaign) }}" onsubmit="return confirm('Send this campaign to all currently opted-in active clients and resellers?');">@csrf<button class="btn btn-light btn-sm" type="submit">Send Now</button></form>@elseif(in_array($campaign->status,['queued','sending']))<span class="muted">Processing queue…</span>@else<span class="muted">Completed {{ $campaign->completed_at?->diffForHumans() ?? $campaign->sent_at?->diffForHumans() }}</span>@endif</td></tr>
   @empty<tr><td colspan="5" class="text-center muted">No campaigns created yet.</td></tr>@endforelse
   </tbody></table></div><div style="margin-top:12px">{{ $campaigns->links() }}</div>
  </section>
 </div>
</div>
@endsection
