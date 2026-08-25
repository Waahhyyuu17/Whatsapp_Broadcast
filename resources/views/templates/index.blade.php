@extends('layouts.app')
@section('title', 'Template Pesan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-navy-500 text-sm">Buat template pesan dengan placeholder <code class="bg-navy-50 px-1 rounded">@{{nama}}</code>, <code class="bg-navy-50 px-1 rounded">@{{nomor_rm}}</code>, dan lainnya.</p>
    <div class="flex gap-2">
        @if($templates->total() > 0)
        <form action="{{ route('templates.destroyAll') }}" method="POST"
              onsubmit="return confirm('Hapus SEMUA template? Campaign yang memakai template ini akan ikut terhapus. Tindakan ini tidak bisa dibatalkan.')">
            @csrf @method('DELETE')
            <button class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-50 transition">
                Hapus Semua
            </button>
        </form>
        @endif
        <a href="{{ route('templates.create') }}"
           class="bg-gold-500 text-navy-950 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
            Buat Template
        </a>
    </div>
</div>

<div class="grid gap-4">
    @forelse($templates as $template)
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-5">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <h3 class="font-display font-semibold text-navy-900">{{ $template->name }}</h3>
                    @if($template->category)
                        <span class="px-2 py-0.5 bg-navy-50 text-navy-600 border border-navy-100 rounded-full text-xs">{{ $template->category }}</span>
                    @endif
                </div>
                <div class="bg-navy-50 rounded-lg p-3 text-sm text-navy-700 whitespace-pre-wrap font-mono">{{ $template->body }}</div>

                @if(!empty($template->variations))
                    <p class="text-xs text-gold-700 mt-2">{{ count($template->variations) }} variasi pesan tersedia (anti-ban)</p>
                @endif
            </div>
            <div class="flex gap-2 ml-4">
                <button onclick="previewTemplate({{ $template->id }})"
                        class="text-navy-600 hover:bg-navy-50 p-2 rounded-lg transition" title="Preview">
                    <i class="fas fa-eye"></i>
                </button>
                <a href="{{ route('templates.edit', $template) }}"
                   class="text-navy-600 hover:bg-navy-50 p-2 rounded-lg transition" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('templates.destroy', $template) }}" method="POST"
                      onsubmit="return confirm('Hapus template ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-8 text-center text-navy-400">
        Belum ada template. <a href="{{ route('templates.create') }}" class="text-gold-600 hover:underline">Buat sekarang</a>.
    </div>
    @endforelse
</div>

{{ $templates->links() }}

{{-- Preview Modal --}}
<div id="previewModal" class="fixed inset-0 bg-navy-950/60 hidden items-center justify-center z-50" style="display:none;">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-display font-semibold text-navy-900">Preview Pesan</h3>
            <button onclick="document.getElementById('previewModal').style.display='none'" class="text-navy-400 hover:text-navy-700 text-sm font-medium">Tutup</button>
        </div>
        <div class="bg-navy-50 rounded-lg p-4 text-sm whitespace-pre-wrap text-navy-800" id="previewContent">Memuat...</div>
        <div class="mt-3 text-xs text-navy-400" id="previewPlaceholders"></div>
    </div>
</div>

@push('scripts')
<script>
function previewTemplate(id) {
    document.getElementById('previewModal').style.display = 'flex';
    document.getElementById('previewContent').innerText = 'Memuat...';

    fetch(`/templates/${id}/preview`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('previewContent').innerText = data.preview;
        document.getElementById('previewPlaceholders').innerText =
            'Placeholder: ' + data.placeholders.map(p => '{{' + p + '}}').join(', ');
    })
    .catch(() => {
        document.getElementById('previewContent').innerText = 'Gagal memuat preview.';
    });
}
</script>
@endpush
@endsection
