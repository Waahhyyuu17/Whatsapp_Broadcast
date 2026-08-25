<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Contact;
use App\Models\MessageTemplate;
use App\Models\SendingLog;
use App\Jobs\SendCampaignJob;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('template')->latest()->paginate(15);
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $templates = MessageTemplate::where('is_active', true)->get();
        $groups    = Contact::whereNotNull('grup')->where('is_active', true)->distinct()->pluck('grup');

        return view('campaigns.create', compact('templates', 'groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'message_template_id' => 'required|exists:message_templates,id',
            'target_grup'         => 'nullable|string',
            'scheduled_at'        => 'nullable|date|after:now',
        ]);

        // Hitung jumlah penerima
        $contactsQuery = Contact::where('is_active', true);
        if (!empty($validated['target_grup'])) {
            $contactsQuery->where('grup', $validated['target_grup']);
        }
        $contacts = $contactsQuery->get();

        if ($contacts->isEmpty()) {
            return back()->with('error', 'Tidak ada kontak yang sesuai filter!');
        }

        $template = MessageTemplate::findOrFail($validated['message_template_id']);

        // Buat campaign
        $campaign = Campaign::create([
            'name'                => $validated['name'],
            'message_template_id' => $validated['message_template_id'],
            'status'              => 'draft',
            'target_grup'         => $validated['target_grup'] ?? null,
            'total_recipients'    => $contacts->count(),
            'pending_count'       => $contacts->count(),
            'scheduled_at'        => $validated['scheduled_at'] ?? null,
        ]);

        // Generate pesan untuk setiap kontak
        foreach ($contacts as $contact) {
            $messageBody = $template->render($contact->getPlaceholderData());

            CampaignMessage::create([
                'campaign_id'  => $campaign->id,
                'contact_id'   => $contact->id,
                'message_body' => $messageBody,
                'status'       => 'pending',
            ]);
        }

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', "Campaign dibuat dengan {$contacts->count()} penerima!");
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('template');
        $messages = $campaign->messages()
            ->with('contact')
            ->latest()
            ->paginate(20);

        $stats = [
            'sent'    => $campaign->messages()->where('status', 'sent')->count(),
            'pending' => $campaign->messages()->where('status', 'pending')->count(),
            'failed'  => $campaign->messages()->where('status', 'failed')->count(),
        ];

        return view('campaigns.show', compact('campaign', 'messages', 'stats'));
    }

    /**
     * Status & daftar pesan terbaru untuk polling real-time di halaman detail
     */
    public function poll(Request $request, Campaign $campaign)
    {
        $stats = [
            'sent'    => $campaign->messages()->where('status', 'sent')->count(),
            'pending' => $campaign->messages()->where('status', 'pending')->count(),
            'failed'  => $campaign->messages()->where('status', 'failed')->count(),
        ];

        $messages = $campaign->messages()
            ->with('contact')
            ->latest()
            ->paginate(20, ['*'], 'page', $request->integer('page', 1));

        return response()->json([
            'status'              => $campaign->status,
            'total_recipients'    => $campaign->total_recipients,
            'progress_percentage' => $campaign->progress_percentage,
            'stats'               => $stats,
            'messages'            => $messages->getCollection()->map(fn ($m) => [
                'id'      => $m->id,
                'nama'    => $m->contact->nama ?? '-',
                'no_hp'   => $m->contact->no_hp ?? '-',
                'excerpt' => Str::limit($m->message_body, 80),
                'full'    => $m->message_body,
                'status'  => $m->status,
                'error'   => $m->error_message,
                'sent_at' => $m->sent_at?->format('d/m H:i'),
            ]),
        ]);
    }

    /**
     * Mulai kirim campaign
     */
    public function start(Campaign $campaign)
    {
        if (!in_array($campaign->status, ['draft', 'paused'])) {
            return back()->with('error', 'Campaign tidak bisa dimulai dari status: ' . $campaign->status);
        }

        // Cek jam operasional
        if (!WhatsAppService::isWithinOperatingHours()) {
            return back()->with('error', 'Di luar jam operasional (' .
                config('whatsapp.anti_ban.operating_hours.start') . ':00 - ' .
                config('whatsapp.anti_ban.operating_hours.end') . ':00). Campaign akan dikirim di jam operasional.');
        }

        // Cek limit harian
        if (SendingLog::isDailyLimitReached()) {
            return back()->with('error', 'Limit harian sudah tercapai! Sisa kuota: ' . SendingLog::remainingQuota());
        }

        $campaign->update(['status' => 'queued']);

        // Dispatch job
        SendCampaignJob::dispatch($campaign->id);

        return back()->with('success', 'Campaign mulai dikirim! Pesan akan dikirim secara bertahap (anti-ban).');
    }

    /**
     * Pause campaign
     */
    public function pause(Campaign $campaign)
    {
        if (!in_array($campaign->status, ['running', 'queued'], true)) {
            return back()->with('error', 'Hanya campaign yang sedang berjalan atau menunggu antrian yang bisa di-pause.');
        }

        $campaign->update(['status' => 'paused']);

        return back()->with('success', 'Campaign di-pause. Anda bisa melanjutkan nanti.');
    }

    /**
     * Kirim ulang pesan yang gagal
     */
    public function retryFailed(Campaign $campaign)
    {
        $failedMessages = $campaign->messages()->where('status', 'failed')->get();

        if ($failedMessages->isEmpty()) {
            return back()->with('info', 'Tidak ada pesan gagal untuk dikirim ulang.');
        }

        foreach ($failedMessages as $msg) {
            $msg->update([
                'status'        => 'pending',
                'error_message' => null,
            ]);
        }

        $campaign->update([
            'pending_count' => $campaign->messages()->where('status', 'pending')->count(),
            'failed_count'  => 0,
            'status'        => 'queued',
        ]);

        SendCampaignJob::dispatch($campaign->id);

        return back()->with('success', "{$failedMessages->count()} pesan gagal dijadwalkan ulang!");
    }

    /**
     * Kirim tes ke satu nomor
     */
    public function testSend(Request $request)
    {
        $request->validate([
            'phone'   => 'required|string',
            'message' => 'required|string',
        ]);

        $wa     = new WhatsAppService();
        $result = $wa->sendMessage($request->phone, $request->message);

        return response()->json($result);
    }

    public function destroy(Campaign $campaign)
    {
        if ($campaign->status === 'running') {
            return back()->with('error', 'Tidak bisa menghapus campaign yang sedang berjalan!');
        }

        $campaign->messages()->delete();
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign berhasil dihapus!');
    }

    /**
     * Hapus semua campaign sekaligus (yang sedang berjalan/antrian dilewati demi keamanan)
     */
    public function destroyAll()
    {
        $deletable = Campaign::whereNotIn('status', ['running', 'queued'])->get();
        $skipped   = Campaign::whereIn('status', ['running', 'queued'])->count();

        foreach ($deletable as $campaign) {
            $campaign->messages()->delete();
            $campaign->delete();
        }

        $message = "{$deletable->count()} campaign berhasil dihapus semua!";
        if ($skipped > 0) {
            $message .= " {$skipped} campaign yang sedang berjalan/antrian dilewati, pause atau tunggu selesai dulu.";
        }

        return redirect()->route('campaigns.index')->with('success', $message);
    }
}
