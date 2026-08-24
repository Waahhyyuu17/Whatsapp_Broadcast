@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5 border-t-4 border-t-navy-700">
        <p class="text-xs font-medium text-navy-400 uppercase tracking-wide">Total Kontak</p>
        <p class="font-display text-3xl font-semibold text-navy-900 mt-2">{{ number_format($stats['total_contacts']) }}</p>
    </div>

    <div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5 border-t-4 border-t-gold-400">
        <p class="text-xs font-medium text-navy-400 uppercase tracking-wide">Terkirim Hari Ini</p>
        <p class="font-display text-3xl font-semibold text-gold-600 mt-2">{{ $stats['sent_today'] }}</p>
    </div>

    <div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5 border-t-4 border-t-navy-400">
        <p class="text-xs font-medium text-navy-400 uppercase tracking-wide">Sisa Kuota Harian</p>
        <p class="font-display text-3xl font-semibold text-navy-700 mt-2">{{ $stats['remaining_quota'] }}</p>
    </div>

    <div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5 border-t-4 border-t-red-400">
        <p class="text-xs font-medium text-navy-400 uppercase tracking-wide">Gagal Hari Ini</p>
        <p class="font-display text-3xl font-semibold text-red-600 mt-2">{{ $stats['failed_today'] }}</p>
    </div>
</div>

{{-- Anti-Ban Settings Info --}}
<div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5 mb-6">
    <h3 class="font-display font-semibold text-navy-900 mb-3">Pengaturan Anti-Ban Aktif</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
        <div class="bg-navy-50 rounded-lg p-3">
            <span class="text-navy-400 text-xs uppercase tracking-wide">Delay Antar Pesan</span>
            <p class="font-semibold text-navy-800 mt-0.5">{{ config('whatsapp.anti_ban.delay_min') }} sampai {{ config('whatsapp.anti_ban.delay_max') }} detik</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-3">
            <span class="text-navy-400 text-xs uppercase tracking-wide">Ukuran Batch</span>
            <p class="font-semibold text-navy-800 mt-0.5">{{ config('whatsapp.anti_ban.batch_size') }} pesan per batch</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-3">
            <span class="text-navy-400 text-xs uppercase tracking-wide">Jeda Antar Batch</span>
            <p class="font-semibold text-navy-800 mt-0.5">{{ config('whatsapp.anti_ban.batch_delay_min') }} sampai {{ config('whatsapp.anti_ban.batch_delay_max') }} detik</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-3">
            <span class="text-navy-400 text-xs uppercase tracking-wide">Jam Operasional</span>
            <p class="font-semibold text-navy-800 mt-0.5">07.00 sampai 15.00</p>
        </div>
    </div>
</div>

{{-- Recent Campaigns --}}
<div class="bg-white rounded-xl border border-navy-100 shadow-sm p-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-display font-semibold text-navy-900">Campaign Terakhir</h3>
        <a href="{{ route('campaigns.create') }}" class="bg-gold-500 text-navy-950 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
            Buat Campaign
        </a>
    </div>

    @if($recentCampaigns->isEmpty())
        <p class="text-navy-400 text-center py-8">Belum ada campaign. Mulai buat yang pertama.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-navy-50">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Nama</th>
                        <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Template</th>
                        <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Progress</th>
                        <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Status</th>
                        <th class="text-right px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy-50">
                    @foreach($recentCampaigns as $campaign)
                    <tr class="hover:bg-navy-50/60">
                        <td class="px-4 py-3 font-medium text-navy-800 whitespace-nowrap max-w-[220px] truncate" title="{{ $campaign->name }}">{{ $campaign->name }}</td>
                        <td class="px-4 py-3 text-navy-500 whitespace-nowrap max-w-[180px] truncate" title="{{ $campaign->template->name ?? '-' }}">{{ $campaign->template->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="flex items-center gap-2 justify-center">
                                <div class="w-24 bg-navy-100 rounded-full h-2 flex-shrink-0">
                                    <div class="bg-gold-400 h-2 rounded-full" style="width: {{ $campaign->progress_percentage }}%"></div>
                                </div>
                                <span class="text-xs text-navy-500">{{ $campaign->sent_count }}/{{ $campaign->total_recipients }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'draft' => 'bg-navy-50 text-navy-500',
                                    'queued' => 'bg-navy-100 text-navy-700',
                                    'running' => 'bg-gold-100 text-gold-700',
                                    'paused' => 'bg-navy-50 text-navy-400',
                                    'completed' => 'bg-emerald-50 text-emerald-700',
                                    'failed' => 'bg-red-50 text-red-700',
                                ];
                            @endphp
                            <span class="inline-block px-2 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $statusColors[$campaign->status] ?? 'bg-navy-50 text-navy-500' }}">
                                {{ ucfirst($campaign->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('campaigns.show', $campaign) }}" class="text-navy-600 hover:text-gold-600 font-medium">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
