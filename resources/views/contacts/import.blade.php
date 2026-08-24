@extends('layouts.app')
@section('title', 'Import Kontak')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6">
        <h3 class="font-display font-semibold text-navy-900 mb-4">Import dari Excel atau CSV</h3>

        <div class="bg-navy-50 border border-navy-100 rounded-lg p-4 mb-6 text-sm text-navy-700">
            <p class="font-semibold mb-2 text-navy-800">Format kolom yang didukung</p>
            <p>File harus memiliki header di baris pertama. Kolom yang dikenali:</p>
            <div class="mt-2 grid grid-cols-2 gap-1 text-xs">
                <span><code class="bg-white border border-navy-100 px-1 rounded">nama</code> atau <code class="bg-white border border-navy-100 px-1 rounded">name</code>, untuk Nama (wajib)</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">no_hp</code> atau <code class="bg-white border border-navy-100 px-1 rounded">phone</code>, untuk No HP (wajib)</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">nomor_rm</code> atau <code class="bg-white border border-navy-100 px-1 rounded">no_rm</code>, untuk Nomor RM</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">alamat</code> atau <code class="bg-white border border-navy-100 px-1 rounded">address</code>, untuk Alamat</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">poli</code>, untuk Poli</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">dokter</code>, untuk Dokter</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">tanggal_kunjungan</code>, untuk Tanggal</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">jam_kunjungan</code>, untuk Jam</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">diagnosa</code>, untuk Diagnosa</span>
                <span><code class="bg-white border border-navy-100 px-1 rounded">grup</code>, untuk Grup atau Kategori</span>
            </div>
        </div>

        <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">File Excel atau CSV <span class="text-red-500">*</span></label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                <p class="text-xs text-navy-400 mt-1">Format .xlsx, .xls, atau .csv, maksimal 10MB.</p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-navy-700 mb-1">Grup (opsional)</label>
                <input type="text" name="grup" placeholder="Kosongkan agar grup otomatis dibuat dari tanggal kunjungan"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                <p class="text-xs text-navy-400 mt-1">
                    Jika diisi, semua kontak yang diimport akan masuk grup ini.
                    Jika dikosongkan, grup otomatis dibuat dari kolom <code class="bg-navy-50 px-1 rounded">tanggal_kunjungan</code>,
                    contohnya "Kontrol 30-08-2026".
                </p>
                <p class="text-xs text-gold-800 bg-gold-50 border border-gold-200 rounded px-3 py-2 mt-2">
                    Nomor HP yang sama tidak akan diduplikasi, data lama otomatis ter-update. Kalau pasien yang sama
                    diupload lagi untuk kontrol di tanggal lain, grupnya otomatis pindah ke grup tanggal yang baru,
                    jadi saat buat Campaign, tinggal pilih grup tanggal itu sebagai target.
                </p>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-gold-500 text-navy-950 px-6 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
                    Import
                </button>
                <a href="{{ route('contacts.index') }}"
                   class="bg-white border border-navy-200 text-navy-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
