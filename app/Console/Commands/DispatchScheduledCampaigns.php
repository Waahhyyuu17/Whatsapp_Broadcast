<?php

namespace App\Console\Commands;

use App\Jobs\SendCampaignJob;
use App\Models\Campaign;
use App\Models\SendingLog;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class DispatchScheduledCampaigns extends Command
{
    protected $signature = 'campaigns:dispatch-scheduled';

    protected $description = 'Mulai kirim campaign yang sudah dijadwalkan (scheduled_at) dan waktunya sudah tiba';

    public function handle(): void
    {
        $campaigns = Campaign::where('status', 'draft')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($campaigns->isEmpty()) {
            return;
        }

        foreach ($campaigns as $campaign) {
            if (!WhatsAppService::isWithinOperatingHours()) {
                $this->info("Campaign #{$campaign->id} ({$campaign->name}) menunggu jam operasional.");
                continue;
            }

            if (SendingLog::isDailyLimitReached()) {
                $this->info("Campaign #{$campaign->id} ({$campaign->name}) menunggu, limit harian sudah tercapai.");
                continue;
            }

            $campaign->update(['status' => 'queued']);
            SendCampaignJob::dispatch($campaign->id);

            $this->info("Campaign #{$campaign->id} ({$campaign->name}) dijadwalkan otomatis dan mulai dikirim.");
        }
    }
}
