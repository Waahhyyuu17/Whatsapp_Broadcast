<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'body',
        'variations',
        'category',
        'is_active',
    ];

    protected $casts = [
        'variations' => 'array',
        'is_active'  => 'boolean',
    ];

    /**
     * Parse template dan ganti placeholder dengan data kontak
     */
    public function render(array $placeholders): string
    {
        $body = $this->getBodyVariation();

        foreach ($placeholders as $key => $value) {
            $body = str_replace('{{' . $key . '}}', $value, $body);
        }

        // Anti-ban: tambahkan variasi karakter tak terlihat
        if (config('whatsapp.anti_ban.auto_variation')) {
            $body = $this->addInvisibleVariation($body);
        }

        return $body;
    }

    /**
     * Ambil body atau salah satu variasinya secara random (anti-ban)
     */
    protected function getBodyVariation(): string
    {
        if (!empty($this->variations) && is_array($this->variations)) {
            $allVersions   = array_merge([$this->body], $this->variations);
            return $allVersions[array_rand($allVersions)];
        }

        return $this->body;
    }

    /**
     * Tambahkan variasi invisible character agar setiap pesan unik (anti-ban)
     * Menggunakan zero-width space di posisi random
     */
    protected function addInvisibleVariation(string $message): string
    {
        $zeroWidthChars = ["\u{200B}", "\u{200C}", "\u{200D}", "\u{FEFF}"];
        $words          = explode(' ', $message);
        $totalWords     = count($words);

        // Sisipkan 1-3 zero-width char di posisi random
        $insertCount = rand(1, min(3, $totalWords - 1));
        $positions   = array_rand(range(0, $totalWords - 2), $insertCount);

        if (!is_array($positions)) {
            $positions = [$positions];
        }

        foreach ($positions as $pos) {
            $char         = $zeroWidthChars[array_rand($zeroWidthChars)];
            $words[$pos] .= $char;
        }

        return implode(' ', $words);
    }

    /**
     * Ekstrak placeholder dari body template
     */
    public function getPlaceholders(): array
    {
        preg_match_all('/\{\{(\w+)\}\}/', $this->body, $matches);
        return $matches[1] ?? [];
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}
