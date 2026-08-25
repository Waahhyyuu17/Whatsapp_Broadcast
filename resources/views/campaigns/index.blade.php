@extends('layouts.app')
@section('title', 'Campaign Broadcast')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-navy-500 text-sm">Kelola campaign broadcast WhatsApp Anda.</p>
    <div class="flex gap-2">
        @if($campaigns->total() > 0)
        <form action="{{ route('campaigns.destroyAll') }}" method="POST"
              onsubmit="return confirm('Hapus SEMUA campaign? Campaign yang sedang berjalan/antrian akan dilewati. Tindakan ini tidak bisa dibatalkan.')">
            @csrf @method('DELETE')
            <button class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-50 transition">
                Hapus Semua
            </button>
        </form>
        @endif
        <a href="{{ route('campaigns.create') }}"
           class="bg-gold-500 text-navy-950 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
            Buat Campaign
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-navy-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Nama Campaign</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Template</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Grup Target</th>
                    <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Progress</th>
                    <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Status</th>
                    <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Dibuat</th>
                    <th class="text-right px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-50">
                @forelse($campaigns as $campaign)
                <tr class="hover:bg-navy-50/60">
                    <td class="px-4 py-3 font-medium text-navy-800 whitespace-nowrap max-w-[220px] truncate" title="{{ $campaign->name }}">{{ $campaign->name }}</td>
                    <td class="px-4 py-3 text-navy-500 whitespace-nowrap max-w-[180px] truncate" title="{{ $campaign->template->name ?? '-' }}">{{ $campaign->template->name ?? '-' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($campaign->target_grup)
                            <span class="inline-block px-2 py-0.5 bg-gold-50 text-gold-700 border border-gold-200 rounded-full text-xs whitespace-nowrap">{{ $campaign->target_grup }}</span>
                        @else
                            <span class="text-navy-300">Semua</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2 justify-center">
                            <div class="w-20 bg-navy-100 rounded-full h-2 flex-shrink-0">
                                <div class="bg-gold-400 h-2 rounded-full transition-all" style="width: {{ $campaign->progress_percentage }}%"></div>
                            </div>
                            <span class="text-xs text-navy-500">{{ $campaign->sent_count }}/{{ $campaign->total_recipients }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @php
                            $colors = [
                                'draft' => 'bg-navy-50 text-navy-500',
                                'queued' => 'bg-navy-100 text-navy-700',
                                'running' => 'bg-gold-100 text-gold-700',
                                'paused' => 'bg-navy-50 text-navy-400',
                                'completed' => 'bg-emerald-50 text-emerald-700',
                                'failed' => 'bg-red-50 text-red-700',
                            ];
                        @endphp
                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $colors[$campaign->status] ?? 'bg-navy-50 text-navy-500' }}">
                            {{ ucfirst($campaign->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center text-navy-400 text-xs whitespace-nowrap">{{ $campaign->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                        @if(in_array($campaign->status, ['running', 'queued']))
                            <form action="{{ route('campaigns.pause', $campaign) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-navy-600 hover:text-gold-600 font-medium">Pause</button>
                            </form>
                        @endif
                        <a href="{{ route('campaigns.show', $campaign) }}" class="text-navy-600 hover:text-gold-600 font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-navy-400">
                        Belum ada campaign.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-navy-100">
        {{ $campaigns->links() }}
    </div>
</div>
@endsection
