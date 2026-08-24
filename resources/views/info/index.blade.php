@extends('layouts.app')
@section('title', 'Info')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6 md:p-10">
    <div class="text-center mb-8">
        <h2 class="font-display text-2xl md:text-3xl font-bold text-navy-900">Ada sistem yang ingin dibangun?</h2>
        <p class="text-navy-500 text-sm mt-2 max-w-xl mx-auto">
            Terbuka untuk diskusi seputar pengembangan sistem internal, kerja sama proyek,
            atau kebutuhan lainnya.
        </p>
    </div>

    {{-- Info Tiles --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <div class="bg-navy-50 border border-navy-100 rounded-xl p-4 text-center">
            <div class="w-10 h-10 bg-gold-50 text-gold-600 border border-gold-200 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-envelope"></i>
            </div>
            <p class="text-navy-400 text-xs uppercase tracking-wide">Email</p>
            <p class="text-navy-800 text-sm font-medium mt-1 break-all">wahyuardiansyah1701@gmail.com</p>
        </div>
        <div class="bg-navy-50 border border-navy-100 rounded-xl p-4 text-center">
            <div class="w-10 h-10 bg-gold-50 text-gold-600 border border-gold-200 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fab fa-whatsapp"></i>
            </div>
            <p class="text-navy-400 text-xs uppercase tracking-wide">WhatsApp</p>
            <p class="text-navy-800 text-sm font-medium mt-1">+62 896-7665-8564</p>
        </div>
        <div class="bg-navy-50 border border-navy-100 rounded-xl p-4 text-center">
            <div class="w-10 h-10 bg-gold-50 text-gold-600 border border-gold-200 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-location-dot"></i>
            </div>
            <p class="text-navy-400 text-xs uppercase tracking-wide">Lokasi</p>
            <p class="text-navy-800 text-sm font-medium mt-1">Kota Bekasi, Jawa Barat</p>
        </div>
        <div class="bg-navy-50 border border-navy-100 rounded-xl p-4 text-center">
            <div class="w-10 h-10 bg-gold-50 text-gold-600 border border-gold-200 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-clock"></i>
            </div>
            <p class="text-navy-400 text-xs uppercase tracking-wide">Respon</p>
            <p class="text-navy-800 text-sm font-medium mt-1">Kurang dari 24 jam</p>
        </div>
    </div>

    {{-- Contact & Form --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-display text-lg font-semibold text-navy-900 mb-2">Mari diskusikan kebutuhan Anda.</h3>
            <p class="text-navy-500 text-sm mb-4">
                Bisa lewat form di samping, atau langsung lewat kontak berikut.
            </p>
            <div class="space-y-2">
                <a href="http://portofolio-wahyu.page.gd/" target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fas fa-user text-gold-600 w-4"></i> Portofolio Wahyu Ardiansyah
                </a>
                <a href="mailto:wahyuardiansyah1701@gmail.com"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fas fa-envelope text-gold-600 w-4"></i> wahyuardiansyah1701@gmail.com
                </a>
                <a href="https://wa.me/6289676658564" target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fab fa-whatsapp text-gold-600 w-4"></i> +62 896-7665-8564
                </a>
                <a href="https://github.com/Waahhyyuu17" target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fab fa-github text-gold-600 w-4"></i> github.com/Waahhyyuu17
                </a>
                <a href="https://linkedin.com/in/waahhyyuu17" target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fab fa-linkedin text-gold-600 w-4"></i> linkedin.com/in/waahhyyuu17
                </a>
                <a href="https://instagram.com/waahhyyuu17" target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-navy-50 border border-navy-100 rounded-lg px-4 py-2.5 text-sm text-navy-700 hover:border-gold-300 hover:bg-gold-50 transition">
                    <i class="fab fa-instagram text-gold-600 w-4"></i> instagram.com/waahhyyuu17
                </a>
            </div>
        </div>

        <div class="bg-navy-50 border border-navy-100 rounded-xl p-5" x-data="infoContactForm()">
            <div class="mb-3">
                <label class="block text-sm font-medium text-navy-700 mb-1">Nama</label>
                <input x-model="nama" type="text" placeholder="Nama Anda"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-navy-700 mb-1">Email</label>
                <input x-model="email" type="email" placeholder="email@anda.com"
                       class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-navy-700 mb-1">Pesan</label>
                <textarea x-model="pesan" rows="4" placeholder="Ceritakan kebutuhan Anda"
                          class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none"></textarea>
            </div>
            <button @click="kirim()"
                    class="w-full bg-gold-500 text-navy-950 font-semibold py-2.5 rounded-lg text-sm hover:bg-gold-400 transition">
                Kirim Pesan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function infoContactForm() {
    return {
        nama: '',
        email: '',
        pesan: '',
        kirim() {
            const subject = encodeURIComponent('Diskusi Sistem dari ' + (this.nama || 'Pengunjung'));
            const body = encodeURIComponent('Nama: ' + this.nama + '\nEmail: ' + this.email + '\n\nPesan:\n' + this.pesan);
            window.location.href = `mailto:wahyuardiansyah1701@gmail.com?subject=${subject}&body=${body}`;
        }
    }
}
</script>
@endpush
@endsection
