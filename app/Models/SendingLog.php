<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SendingLog extends Model
{
    protected $fillable = ['log_date', 'messages_sent', 'messages_failed'];

    protected $casts = ['log_date' => 'date'];

    /**
     * Cek apakah limit harian sudah tercapai
     */
    public static function isDailyLimitReached(): bool
    {
        $todayLog = self::where('log_date', now()->toDateString())->first();
        $limit    = config('whatsapp.anti_ban.daily_limit');

        return $todayLog && $todayLog->messages_sent >= $limit;
    }

    /**
     * Tambah counter pesan terkirim hari ini
     */
    public static function incrementSent(): void
    {
        self::updateOrCreate(
            ['log_date' => now()->toDateString()],
            []
        )->increment('messages_sent');
    }

    /**
     * Tambah counter pesan gagal hari ini
     */
    public static function incrementFailed(): void
    {
        self::updateOrCreate(
            ['log_date' => now()->toDateString()],
            []
        )->increment('messages_failed');
    }

    /**
     * Hitung sisa kuota hari ini
     */
    public static function remainingQuota(): int
    {
        $todayLog = self::where('log_date', now()->toDateString())->first();
        $limit    = config('whatsapp.anti_ban.daily_limit');
        $sent     = $todayLog ? $todayLog->messages_sent : 0;

        return max(0, $limit - $sent);
    }
}
