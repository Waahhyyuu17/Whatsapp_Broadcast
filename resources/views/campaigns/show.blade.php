@extends('layouts.app')
@section('title', 'Detail Campaign')

@section('content')
<div
    x-data="campaignMonitor({{
        json_encode([
            'status'   => $campaign->status,
            'progress' => $campaign->progress_percentage,
            'stats'    => $stats,
            'messages' => $messages->getCollection()->map(fn ($m) => [
                'id'      => $m->id,
                'nama'    => $m->contact->nama ?? '-',
                'no_hp'   => $m->contact->no_hp ?? '-',
                'excerpt' => \Illuminate\Support\Str::limit($m->message_body, 80),
                'full'    => $m->message_body,
                'status'  => $m->status,
                'error'   => $m->error_message,
                'sent_at' => $m->sent_at?->format('d/m H:i'),
            ]),
        ])
    }}, {{ $campaign->id }})"
    x-init="init()"
>

<div class="mb-6">
    <a href="{{ route('campaigns.index') }}" class="text-navy-500 hover:text-gold-600 text-sm font-medium">
        Kembali
    </a>
</div>

{{-- Campaign Info --}}
<div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6 mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="font-display text-xl font-semibold text-navy-900 flex items-center gap-2">
                {{ $campaign->name }}
                <span x-show="polling" x-cloak class="inline-flex items-center gap-1.5 text-xs font-medium text-gold-700 bg-gold-50 border border-gold-200 rounded-full px-2 py-0.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-gold-500"></span>
                    </span>
                    Live
                </span>
            </h2>
            <div class="flex items-center gap-4 mt-2 text-sm text-navy-500">
                <span>Template: {{ $campaign->template->name ?? '-' }}</span>
                @if($campaign->target_grup)
                    <span>Grup: {{ $campaign->target_grup }}</span>
                @endif
                <span>Dibuat {{ $campaign->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div class="flex gap-2">
            @if(in_array($campaign->status, ['draft', 'paused']))
                <form action="{{ route('campaigns.start', $campaign) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-gold-500 text-navy-950 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
                        {{ $campaign->status === 'paused' ? 'Lanjutkan' : 'Mulai Kirim' }}
                    </button>
                </form>
            @endif

            @if($campaign->status === 'running')
                <form action="{{ route('campaigns.pause', $campaign) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-white border border-navy-200 text-navy-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">
                        Pause
                    </button>
                </form>
            @endif

            @if($stats['failed'] > 0)
                <form action="{{ route('campaigns.retry', $campaign) }}" method="POST" class="inline">
                    @csrf
                    <button class="bg-navy-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-navy-700 transition">
                        Kirim Ulang Gagal (<span x-text="stats.failed">{{ $stats['failed'] }}</span>)
                    </button>
                </form>
            @endif

            @if($campaign->status !== 'running')
                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline"
                      onsubmit="return confirm('Hapus campaign ini beserta semua pesannya?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:text-red-700 px-2 py-2 text-sm font-medium">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Progress & Stats --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-navy-50 rounded-lg p-4 text-center">
            <p class="font-display text-2xl font-semibold text-navy-900">{{ $campaign->total_recipients }}</p>
            <p class="text-xs text-navy-400 uppercase tracking-wide mt-1">Total Penerima</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-4 text-center">
            <p class="font-display text-2xl font-semibold text-emerald-600" x-text="stats.sent">{{ $stats['sent'] }}</p>
            <p class="text-xs text-navy-400 uppercase tracking-wide mt-1">Terkirim</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-4 text-center">
            <p class="font-display text-2xl font-semibold text-gold-600" x-text="stats.pending">{{ $stats['pending'] }}</p>
            <p class="text-xs text-navy-400 uppercase tracking-wide mt-1">Pending</p>
        </div>
        <div class="bg-navy-50 rounded-lg p-4 text-center">
            <p class="font-display text-2xl font-semibold text-red-600" x-text="stats.failed">{{ $stats['failed'] }}</p>
            <p class="text-xs text-navy-400 uppercase tracking-wide mt-1">Gagal</p>
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="mt-4">
        <div class="flex justify-between text-sm mb-1">
            <span class="text-navy-500">Progress</span>
            <span class="font-semibold text-navy-800"><span x-text="progress"></span>%</span>
        </div>
        <div class="w-full bg-navy-100 rounded-full h-3">
            <div class="bg-gold-400 h-3 rounded-full transition-all" :style="`width: ${progress}%`"></div>
        </div>
    </div>
</div>

{{-- Message List --}}
<div class="bg-white rounded-xl shadow-sm border border-navy-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-navy-100">
        <h3 class="font-display font-semibold text-navy-900">Daftar Pesan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Penerima</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">No HP</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Pesan</th>
                    <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Status</th>
                    <th class="text-center px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Waktu Kirim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-50">
                <template x-for="msg in messages" :key="msg.id">
                    <tr class="hover:bg-navy-50/60" :class="{ 'bg-gold-50/60': flashIds.includes(msg.id) }">
                        <td class="px-4 py-3 font-medium text-navy-800 whitespace-nowrap max-w-[180px] truncate" :title="msg.nama" x-text="msg.nama"></td>
                        <td class="px-4 py-3 text-navy-600 whitespace-nowrap" x-text="msg.no_hp"></td>
                        <td class="px-4 py-3 max-w-xs">
                            <p class="truncate text-navy-500" :title="msg.full" x-text="msg.excerpt"></p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium"
                                  :class="statusBadgeClass(msg.status)"
                                  x-text="msg.status.charAt(0).toUpperCase() + msg.status.slice(1)"></span>
                            <p class="text-xs text-red-500 mt-1" x-show="msg.error" x-text="msg.error"></p>
                        </td>
                        <td class="px-4 py-3 text-center text-xs text-navy-400" x-text="msg.sent_at || '-'"></td>
                    </tr>
                </template>
                <tr x-show="messages.length === 0">
                    <td colspan="5" class="px-4 py-10 text-center text-navy-400">Belum ada pesan.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-navy-100">
        {{ $messages->links() }}
    </div>
</div>

{{-- Toast Notifikasi Real-time --}}
<div class="fixed bottom-5 right-5 z-50 space-y-2 w-80" x-cloak>
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="rounded-lg shadow-lg border-l-4 bg-white p-3"
             :class="toast.status === 'sent' ? 'border-emerald-400' : 'border-red-400'">
            <p class="font-medium text-navy-800 text-sm" x-text="toast.nama"></p>
            <p class="text-xs mt-0.5" :class="toast.status === 'sent' ? 'text-emerald-600' : 'text-red-600'"
               x-text="toast.status === 'sent' ? 'Pesan berhasil terkirim' : 'Pesan gagal terkirim'"></p>
            <p class="text-xs text-navy-400 mt-0.5" x-text="toast.no_hp"></p>
        </div>
    </template>
</div>

</div>{{-- /x-data campaignMonitor --}}

<script>
function campaignMonitor(initial, campaignId) {
    return {
        status: initial.status,
        progress: initial.progress,
        stats: initial.stats,
        messages: initial.messages,
        pollTimer: null,
        polling: false,
        knownStatuses: {},
        toasts: [],
        flashIds: [],
        toastSeq: 0,

        init() {
            this.messages.forEach(m => this.knownStatuses[m.id] = m.status);
            if (['running', 'queued'].includes(this.status)) {
                this.polling = true;
                this.pollTimer = setInterval(() => this.poll(), 3000);
            }
        },

        currentPage() {
            return new URLSearchParams(window.location.search).get('page') || 1;
        },

        async poll() {
            try {
                const res = await fetch(`{{ url('campaigns') }}/${campaignId}/poll?page=${this.currentPage()}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();

                const flashed = [];
                data.messages.forEach(m => {
                    const prev = this.knownStatuses[m.id];
                    if (prev && prev !== m.status && (m.status === 'sent' || m.status === 'failed')) {
                        this.pushToast(m);
                        flashed.push(m.id);
                    }
                    this.knownStatuses[m.id] = m.status;
                });

                this.status = data.status;
                this.stats = data.stats;
                this.progress = data.progress_percentage;
                this.messages = data.messages;
                this.flashIds = flashed;
                if (flashed.length) {
                    setTimeout(() => { this.flashIds = []; }, 2000);
                }

                if (!['running', 'queued'].includes(this.status)) {
                    this.polling = false;
                    clearInterval(this.pollTimer);
                    setTimeout(() => window.location.reload(), 1000);
                }
            } catch (e) {
                // koneksi terputus sesaat, coba lagi di tick berikutnya
            }
        },

        pushToast(m) {
            const id = ++this.toastSeq;
            this.toasts.push({ id, nama: m.nama, no_hp: m.no_hp, status: m.status, visible: true });
            if (this.toasts.length > 4) this.toasts.shift();
            setTimeout(() => {
                const t = this.toasts.find(t => t.id === id);
                if (t) t.visible = false;
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
            }, 3500);
        },

        statusBadgeClass(s) {
            return {
                pending: 'bg-navy-50 text-navy-500',
                sent: 'bg-emerald-50 text-emerald-700',
                failed: 'bg-red-50 text-red-700',
                cancelled: 'bg-navy-100 text-navy-400',
            }[s] || '';
        },
    };
}
</script>
@endsection
