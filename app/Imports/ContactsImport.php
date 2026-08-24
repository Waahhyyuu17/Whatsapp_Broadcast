<?php

namespace App\Imports;

use App\Models\Contact;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class ContactsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    protected ?string $grup;

    public function __construct(?string $grup = null)
    {
        $this->grup = $grup;
    }

    public function model(array $row)
    {
        // Normalisasi key (lowercase, trim)
        $row = array_change_key_case(array_map('trim', $row), CASE_LOWER);

        // Cari kolom nama (bisa 'nama', 'name', 'nama_pasien')
        $nama = $row['nama'] ?? $row['name'] ?? $row['nama_pasien'] ?? null;
        $noHp = $row['no_hp'] ?? $row['phone'] ?? $row['telepon'] ?? $row['no_telp'] ?? $row['nomor_hp'] ?? null;

        if (!$nama || !$noHp) {
            return null;
        }

        $tanggalKunjungan = $this->parseDate($row['tanggal_kunjungan'] ?? $row['tgl_kunjungan'] ?? null);

        // Grup manual (form/kolom excel) diprioritaskan. Jika tidak diisi,
        // grup otomatis dibuat dari tanggal kunjungan agar setiap batch upload
        // (mis. kontrol minggu depan) punya grup sendiri dan tidak tercampur
        // dengan kontak lama yang no_hp-nya sama — meski datanya cuma di-update,
        // bukan diduplikasi (lihat updateOrCreate di bawah).
        $grup = $this->grup ?: ($row['grup'] ?? $row['group'] ?? null);
        if (!$grup && $tanggalKunjungan) {
            $grup = 'Kontrol ' . Carbon::parse($tanggalKunjungan)->format('d-m-Y');
        }

        return Contact::updateOrCreate(
            ['no_hp' => $noHp],
            [
                'nama'              => $nama,
                'nomor_rm'          => $row['nomor_rm'] ?? $row['no_rm'] ?? $row['rm'] ?? null,
                'alamat'            => $row['alamat'] ?? $row['address'] ?? null,
                'poli'              => $row['poli'] ?? $row['poliklinik'] ?? null,
                'dokter'            => $row['dokter'] ?? $row['doctor'] ?? $row['nama_dokter'] ?? null,
                'tanggal_kunjungan' => $tanggalKunjungan,
                'jam_kunjungan'     => $row['jam_kunjungan'] ?? $row['jam'] ?? null,
                'diagnosa'          => $row['diagnosa'] ?? $row['diagnosis'] ?? null,
                'grup'              => $grup,
                'is_active'         => true,
            ]
        );
    }

    public function rules(): array
    {
        return [
            // Minimal harus ada nama dan no_hp
        ];
    }

    protected function parseDate($value)
    {
        if (!$value) return null;
        try {
            return \Carbon\Carbon::parse($value)->toDateString();
        } catch (\Exception $e) {
            return null;
        }
    }
}
