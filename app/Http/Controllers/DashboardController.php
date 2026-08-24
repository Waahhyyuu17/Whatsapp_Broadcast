<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\CampaignMessage;
use App\Models\SendingLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_contacts'  => Contact::where('is_active', true)->count(),
            'total_campaigns' => Campaign::count(),
            'sent_today'      => SendingLog::where('log_date', now()->toDateString())->value('messages_sent') ?? 0,
            'daily_limit'     => config('whatsapp.anti_ban.daily_limit'),
            'remaining_quota' => SendingLog::remainingQuota(),
            'failed_today'    => SendingLog::where('log_date', now()->toDateString())->value('messages_failed') ?? 0,
        ];

        $recentCampaigns = Campaign::with('template')
            ->latest()
            ->take(5)
            ->get();

        $sendingHistory = SendingLog::orderBy('log_date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        return view('dashboard.index', compact('stats', 'recentCampaigns', 'sendingHistory'));
    }
}
