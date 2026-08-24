@extends('layouts.app')
@section('title', 'Buat Campaign Baru')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6">
        <form action="{{ route('campaigns.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Nama Campaign <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="misal: Reminder Kunjungan Agustus 2026"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Template Pesan <span class="text-red-500">*</span></label>
                <select name="message_template_id" required
                        class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                    <option value="">Pilih Template</option>
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}" {{ old('message_template_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->name }} {{ $t->category ? "({$t->category})" : '' }}
                        </option>
                    @endforeach
                </select>
                @if($templates->isEmpty())
                    <p class="text-xs text-gold-700 mt-1">
                        Belum ada template. <a href="{{ route('templates.create') }}" class="underline">Buat dulu</a>.
                    </p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Target Grup Kontak</label>
                <select name="target_grup"
                        class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                    <option value="">Semua Kontak Aktif</option>
                    @foreach($groups as $g)
                        <option value="{{ $g }}" {{ old('target_grup') === $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-navy-700 mb-1">Jadwalkan (opsional)</label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                <p class="text-xs text-navy-400 mt-1">Kosongkan jika ingin kirim manual.</p>
            </div>

            {{-- Anti-Ban Info --}}
            <div class="bg-navy-50 border border-navy-100 rounded-lg p-4 mb-6 text-sm text-navy-700">
                <p class="font-semibold mb-1 text-navy-800">Mode Anti-Ban Aktif</p>
                <p>Pesan akan dikirim dengan delay {{ config('whatsapp.anti_ban.delay_min') }} sampai {{ config('whatsapp.anti_ban.delay_max') }} detik,
                   batch {{ config('whatsapp.anti_ban.batch_size') }} pesan, dan jeda antar batch {{ config('whatsapp.anti_ban.batch_delay_min') }} sampai {{ config('whatsapp.anti_ban.batch_delay_max') }} detik.
                   Maksimal {{ config('whatsapp.anti_ban.daily_limit') }} pesan per hari.</p>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-gold-500 text-navy-950 px-6 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
                    Buat Campaign
                </button>
                <a href="{{ route('campaigns.index') }}"
                   class="bg-white border border-navy-200 text-navy-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
