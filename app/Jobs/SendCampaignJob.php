<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\SendingLog;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 1;
    public int $timeout = 3600; // 1 jam max

    public function __construct(
        protected int $campaignId
    ) {}

    public function handle(WhatsAppService $wa): void
    {
        $campaign = Campaign::with('template')->find($this->campaignId);

        if (!$campaign || in_array($campaign->status, ['completed', 'paused'], true)) {
            return;
        }

        $campaign->update([
            'status'     => 'running',
            'started_at' => now(),
        ]);

        $batchSize    = config('whatsapp.anti_ban.batch_size');
        $batchCounter = 0;

        // Ambil pesan yang masih pending
        $pendingMessages = CampaignMessage::where('campaign_id', $campaign->id)
            ->where('status', 'pending')
            ->with('contact')
            ->get();

        foreach ($pendingMessages as $msg) {
            // --- ANTI-BAN CHECKS ---

            // 1. Cek apakah campaign di-pause
            $campaign->refresh();
            if ($campaign->status === 'paused') {
                Log::info("Campaign #{$campaign->id} paused. Stopping.");
                return;
            }

            // 2. Cek jam operasional
            if (!WhatsAppService::isWithinOperatingHours()) {
                Log::info("Di luar jam operasional. Campaign #{$campaign->id} dijadwalkan ulang.");
                $campaign->update(['status' => 'paused']);
                // Jadwalkan ulang besok pagi
                self::dispatch($this->campaignId)
                    ->delay(now()->addDay()->setHour(config('whatsapp.anti_ban.operating_hours.start')));
                return;
            }

            // 3. Cek limit harian
            if (SendingLog::isDailyLimitReached()) {
                Log::info("Daily limit tercapai. Campaign #{$campaign->id} dijadwalkan ulang besok.");
                $campaign->update(['status' => 'paused']);
                self::dispatch($this->campaignId)
                    ->delay(now()->addDay()->setHour(config('whatsapp.anti_ban.operating_hours.start')));
                return;
            }

            // 4. Batch delay — istirahat panjang setelah N pesan
            $batchCounter++;
            if ($batchCounter > $batchSize) {
                $batchDelay   = WhatsAppService::getBatchDelay();
                $batchCounter = 0;
                Log::info("Batch delay {$batchDelay}s untuk campaign #{$campaign->id}");
                sleep($batchDelay);
            }

            // --- KIRIM PESAN ---
            try {
                // Sapaan (Pagi/Siang/Sore/Malam) menyesuaikan jam saat pesan benar-benar terkirim
                $finalMessage = str_replace('{{salam}}', WhatsAppService::getGreeting(), $msg->message_body);

                $result = $wa->sendMessage(
                    $msg->contact->formatted_phone,
                    $finalMessage
                );

                if ($result['success']) {
                    $msg->update([
                        'status'       => 'sent',
                        'message_body' => $finalMessage,
                        'response'     => json_encode($result['response'] ?? ''),
                        'sent_at'      => now(),
                    ]);
                    $campaign->increment('sent_count');
                    $campaign->decrement('pending_count');
                    SendingLog::incrementSent();
                } else {
                    $this->handleFailure($msg, $campaign, $result['message']);
                }
            } catch (\Exception $e) {
                $this->handleFailure($msg, $campaign, $e->getMessage());
            }

            // 5. Random delay antar pesan
            $delay = WhatsAppService::getRandomDelay();
            sleep($delay);
        }

        // Selesai
        $campaign->refresh();
        if ($campaign->pending_count <= 0) {
            $campaign->update([
                'status'       => 'completed',
                'completed_at' => now(),
            ]);
        }
    }

    protected function handleFailure(CampaignMessage $msg, Campaign $campaign, string $error): void
    {
        $msg->update([
            'status'        => 'failed',
            'error_message' => $error,
            'retry_count'   => $msg->retry_count + 1,
        ]);
        $campaign->increment('failed_count');
        $campaign->decrement('pending_count');
        SendingLog::incrementFailed();

        Log::warning("Pesan gagal ke {$msg->contact->no_hp}: {$error}");
    }
}
