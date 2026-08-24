<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'no_hp',
        'nomor_rm',
        'alamat',
        'poli',
        'dokter',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'diagnosa',
        'grup',
        'custom_fields',
        'is_active',
    ];

    protected $casts = [
        'custom_fields'     => 'array',
        'tanggal_kunjungan' => 'date',
        'is_active'         => 'boolean',
    ];

    /**
     * Format nomor HP ke format internasional (62xxx)
     */
    public function getFormattedPhoneAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->no_hp);

        if (str_starts_with($phone, '08')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '+62')) {
            $phone = substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }

    /**
     * Ambil semua placeholder data untuk template
     */
    public function getPlaceholderData(): array
    {
        $data = [
            'nama'              => $this->nama,
            'no_hp'             => $this->no_hp,
            'nomor_rm'          => $this->nomor_rm ?? '-',
            'alamat'            => $this->alamat ?? '-',
            'poli'              => $this->poli ?? '-',
            'dokter'            => $this->dokter ?? '-',
            'tanggal_kunjungan' => $this->tanggal_kunjungan
                                    ? $this->tanggal_kunjungan->format('d-m-Y')
                                    : '-',
            'jam_kunjungan'     => $this->jam_kunjungan ?? '-',
            'diagnosa'          => $this->diagnosa ?? '-',
            'grup'              => $this->grup ?? '-',
        ];

        // Tambahkan custom fields
        if ($this->custom_fields) {
            foreach ($this->custom_fields as $key => $value) {
                $data[$key] = $value;
            }
        }

        return $data;
    }

    public function campaignMessages()
    {
        return $this->hasMany(CampaignMessage::class);
    }
}
