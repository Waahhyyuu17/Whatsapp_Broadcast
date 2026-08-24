@extends('layouts.app')
@section('title', isset($template) ? 'Edit Template' : 'Buat Template')

@section('content')
<div class="max-w-3xl" x-data="templateForm()">
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6">

        {{-- Placeholder Reference --}}
        <div class="bg-navy-50 border border-navy-100 rounded-lg p-4 mb-6 text-sm">
            <p class="font-semibold text-navy-800 mb-2">Placeholder yang tersedia</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['nama','no_hp','nomor_rm','alamat','poli','dokter','tanggal_kunjungan','jam_kunjungan','diagnosa','salam'] as $ph)
                    <button type="button" @click="insertPlaceholder('{{ $ph }}')"
                            class="bg-white border border-gold-300 text-gold-700 px-2 py-0.5 rounded text-xs font-mono hover:bg-gold-50 cursor-pointer">
                        @{{ '{{' . $ph . '}}' }}
                    </button>
                @endforeach
            </div>
            <p class="text-xs text-navy-400 mt-2">Klik placeholder untuk menyisipkan ke pesan.</p>
        </div>

        <form action="{{ isset($template) ? route('templates.update', $template) : route('templates.store') }}" method="POST">
            @csrf
            @if(isset($template)) @method('PUT') @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Nama Template <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $template->name ?? '') }}" required
                       placeholder="misal: Reminder Kunjungan"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $template->category ?? '') }}"
                       placeholder="misal: Reminder, Promosi, Info"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Isi Pesan Utama <span class="text-red-500">*</span></label>
                <textarea name="body" id="messageBody" rows="6" required
                          placeholder="Contoh:&#10;Assalamualaikum @{{nama}},&#10;&#10;Ini adalah pengingat kunjungan Anda:&#10;No RM: @{{nomor_rm}}&#10;Poli: @{{poli}}&#10;Dokter: @{{dokter}}&#10;Tanggal: @{{tanggal_kunjungan}}&#10;Jam: @{{jam_kunjungan}}&#10;&#10;Mohon datang 15 menit sebelum jadwal.&#10;Terima kasih."
                          class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none font-mono">{{ old('body', $template->body ?? '') }}</textarea>
            </div>

            {{-- Variasi Pesan untuk Anti-Ban --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-navy-700 mb-1">Variasi Pesan (Anti-Ban)</label>
                <p class="text-xs text-navy-400 mb-3">Tambahkan beberapa variasi pesan. Sistem akan memilih secara acak agar setiap pesan unik.</p>

                <template x-for="(variation, index) in variations" :key="index">
                    <div class="mb-3 relative">
                        <textarea :name="'variations[' + index + ']'" rows="4"
                                  x-model="variations[index]"
                                  placeholder="Tulis variasi pesan di sini, gunakan placeholder yang sama"
                                  class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none font-mono pr-16"></textarea>
                        <button type="button" @click="removeVariation(index)"
                                class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
                    </div>
                </template>

                <button type="button" @click="addVariation()"
                        class="text-gold-700 text-sm font-medium hover:underline">
                    Tambah Variasi
                </button>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-gold-500 text-navy-950 px-6 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
                    {{ isset($template) ? 'Update' : 'Simpan' }}
                </button>
                <a href="{{ route('templates.index') }}"
                   class="bg-white border border-navy-200 text-navy-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function templateForm() {
    return {
        variations: {!! json_encode(old('variations', $template->variations ?? [])) !!} || [],
        addVariation() {
            this.variations.push('');
        },
        removeVariation(index) {
            this.variations.splice(index, 1);
        },
        insertPlaceholder(name) {
            const textarea = document.getElementById('messageBody');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const placeholder = '{{' + name + '}}';
            textarea.value = text.substring(0, start) + placeholder + text.substring(end);
            textarea.selectionStart = textarea.selectionEnd = start + placeholder.length;
            textarea.focus();
        }
    }
}
</script>
@endpush
@endsection
