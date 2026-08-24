<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\MessageTemplate;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Sample Contacts
        $contacts = [
            ['nama' => 'Budi Santoso',    'no_hp' => '08123456001', 'nomor_rm' => 'RM-2024-001', 'poli' => 'Poli Umum',   'dokter' => 'dr. Andi Wijaya',   'tanggal_kunjungan' => now()->addDays(3), 'jam_kunjungan' => '09:00', 'grup' => 'Pasien BPJS'],
            ['nama' => 'Siti Rahmawati',  'no_hp' => '08123456002', 'nomor_rm' => 'RM-2024-002', 'poli' => 'Poli Gigi',   'dokter' => 'drg. Maya Sari',    'tanggal_kunjungan' => now()->addDays(3), 'jam_kunjungan' => '10:00', 'grup' => 'Pasien BPJS'],
            ['nama' => 'Ahmad Fadilah',   'no_hp' => '08123456003', 'nomor_rm' => 'RM-2024-003', 'poli' => 'Poli Anak',   'dokter' => 'dr. Rini Susanti',  'tanggal_kunjungan' => now()->addDays(5), 'jam_kunjungan' => '08:30', 'grup' => 'Pasien Umum'],
            ['nama' => 'Dewi Lestari',    'no_hp' => '08123456004', 'nomor_rm' => 'RM-2024-004', 'poli' => 'Poli Mata',   'dokter' => 'dr. Hendra Sp.M',   'tanggal_kunjungan' => now()->addDays(7), 'jam_kunjungan' => '11:00', 'grup' => 'Pasien Umum'],
            ['nama' => 'Rizky Pratama',   'no_hp' => '08123456005', 'nomor_rm' => 'RM-2024-005', 'poli' => 'Poli Dalam',  'dokter' => 'dr. Yusuf Sp.PD',   'tanggal_kunjungan' => now()->addDays(2), 'jam_kunjungan' => '09:30', 'grup' => 'Pasien BPJS'],
        ];

        foreach ($contacts as $c) {
            Contact::create($c);
        }

        // Sample Templates
        MessageTemplate::create([
            'name'     => 'Reminder Kunjungan',
            'category' => 'Reminder',
            'body'     => "Assalamualaikum {{nama}},\n\nKami mengingatkan jadwal kunjungan Anda:\n\n📋 No RM: {{nomor_rm}}\n🏥 Poli: {{poli}}\n👨‍⚕️ Dokter: {{dokter}}\n📅 Tanggal: {{tanggal_kunjungan}}\n⏰ Jam: {{jam_kunjungan}}\n\nMohon hadir 15 menit sebelum jadwal.\nTerima kasih. 🙏\n\n_RS Sehat Sentosa_",
            'variations' => [
                "Halo {{nama}},\n\nPengingat jadwal kunjungan Anda di RS Sehat Sentosa:\n\nNo. RM: {{nomor_rm}}\nPoli: {{poli}}\nDokter: {{dokter}}\nTanggal: {{tanggal_kunjungan}}\nJam: {{jam_kunjungan}}\n\nSilakan datang 15 menit lebih awal.\nSalam sehat! 🙏",
                "Selamat pagi {{nama}},\n\nIni adalah pengingat dari RS Sehat Sentosa untuk kunjungan Anda:\n\n• No RM: {{nomor_rm}}\n• Poli: {{poli}}\n• Dokter: {{dokter}}\n• Tanggal: {{tanggal_kunjungan}}\n• Jam: {{jam_kunjungan}}\n\nJangan lupa bawa kartu identitas dan kartu BPJS ya.\nTerima kasih 🙏",
            ],
        ]);

        MessageTemplate::create([
            'name'     => 'Promo Layanan',
            'category' => 'Promosi',
            'body'     => "Halo {{nama}}! 👋\n\nRS Sehat Sentosa punya promo spesial bulan ini:\n✅ Medical Check-Up mulai Rp 150.000\n✅ Konsultasi dokter spesialis GRATIS untuk pasien lama\n\nNo. RM Anda: {{nomor_rm}}\nHubungi kami untuk reservasi.\n\nSalam sehat! 🏥",
            'variations' => [],
        ]);
    }
}
