<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $gateway;
    protected array $config;

    public function __construct()
    {
        $this->gateway = config('whatsapp.gateway');
        $this->config  = config("whatsapp.gateways.{$this->gateway}", []);
    }

    /**
     * Kirim pesan WA melalui gateway yang dipilih
     */
    public function sendMessage(string $phoneNumber, string $message): array
    {
        try {
            return match ($this->gateway) {
                'fonnte'  => $this->sendViaFonnte($phoneNumber, $message),
                'wablas'  => $this->sendViaWablas($phoneNumber, $message),
                'custom'  => $this->sendViaCustom($phoneNumber, $message),
                default   => $this->sendViaFonnte($phoneNumber, $message),
            };
        } catch (\Exception $e) {
            Log::error("WA Send Error [{$this->gateway}]: " . $e->getMessage(), [
                'phone'   => $phoneNumber,
                'gateway' => $this->gateway,
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Kirim via Fonnte
     */
    protected function sendViaFonnte(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->config['token'],
        ])->post($this->config['url'], [
            'target'       => $phone,
            'message'      => $message,
            'countryCode'  => '62',
        ]);

        $body = $response->json();

        return [
            'success'  => $response->successful() && ($body['status'] ?? false),
            'message'  => $body['reason'] ?? ($body['message'] ?? 'Unknown'),
            'response' => $body,
        ];
    }

    /**
     * Kirim via Wablas
     */
    protected function sendViaWablas(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->config['token'],
        ])->post($this->config['url'], [
            'phone'   => $phone,
            'message' => $message,
        ]);

        $body = $response->json();

        return [
            'success'  => $response->successful() && ($body['status'] ?? false),
            'message'  => $body['message'] ?? 'Unknown',
            'response' => $body,
        ];
    }

    /**
     * Kirim via Custom API
     */
    protected function sendViaCustom(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->config['token'],
            'Content-Type'  => 'application/json',
        ])->send($this->config['method'] ?? 'POST', $this->config['url'], [
            'json' => [
                'phone'   => $phone,
                'message' => $message,
            ],
        ]);

        $body = $response->json();

        return [
            'success'  => $response->successful(),
            'message'  => $body['message'] ?? 'Unknown',
            'response' => $body,
        ];
    }

    /**
     * Cek apakah sekarang dalam jam operasional.
     *
     * Operasional berjalan 24 jam, terbagi menjadi 4 sesi (pagi, siang, sore, malam)
     * yang bersama-sama menutupi seluruh 24 jam. Sesi tertentu bisa dinonaktifkan lewat
     * konfigurasi whatsapp.anti_ban.active_sessions (env WA_ACTIVE_SESSIONS) kalau memang
     * ingin membatasi pengiriman hanya di sesi tertentu.
     */
    public static function isWithinOperatingHours(): bool
    {
        $activeSessions = config('whatsapp.anti_ban.active_sessions', ['pagi', 'siang', 'sore', 'malam']);

        return in_array(self::getCurrentSession(), $activeSessions, true);
    }

    /**
     * Sesi waktu saat ini: pagi, siang, sore, atau malam.
     * Batasnya sama dengan yang dipakai getGreeting() agar konsisten.
     */
    public static function getCurrentSession(): string
    {
        return strtolower(self::getGreeting());
    }

    /**
     * Hitung delay random antar pesan
     */
    public static function getRandomDelay(): int
    {
        return rand(
            config('whatsapp.anti_ban.delay_min'),
            config('whatsapp.anti_ban.delay_max')
        );
    }

    /**
     * Hitung delay random antar batch
     */
    public static function getBatchDelay(): int
    {
        return rand(
            config('whatsapp.anti_ban.batch_delay_min'),
            config('whatsapp.anti_ban.batch_delay_max')
        );
    }

    /**
     * Sapaan (Pagi/Siang/Sore/Malam) berdasarkan jam saat ini
     */
    public static function getGreeting(): string
    {
        $hour = now()->hour;

        return match (true) {
            $hour >= 4 && $hour < 11  => 'Pagi',
            $hour >= 11 && $hour < 15 => 'Siang',
            $hour >= 15 && $hour < 18 => 'Sore',
            default                   => 'Malam',
        };
    }
}
