@extends('layouts.app')
@section('title', isset($contact) ? 'Edit Kontak' : 'Tambah Kontak')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-navy-100 p-6">
        <form action="{{ isset($contact) ? route('contacts.update', $contact) : route('contacts.store') }}" method="POST">
            @csrf
            @if(isset($contact)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $contact->nama ?? '') }}" required
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">No HP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $contact->no_hp ?? '') }}" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Nomor RM</label>
                    <input type="text" name="nomor_rm" value="{{ old('nomor_rm', $contact->nomor_rm ?? '') }}"
                           placeholder="RM-2024-001"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Poli</label>
                    <input type="text" name="poli" value="{{ old('poli', $contact->poli ?? '') }}"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Dokter</label>
                    <input type="text" name="dokter" value="{{ old('dokter', $contact->dokter ?? '') }}"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan"
                           value="{{ old('tanggal_kunjungan', isset($contact) && $contact->tanggal_kunjungan ? $contact->tanggal_kunjungan->format('Y-m-d') : '') }}"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Jam Kunjungan</label>
                    <input type="time" name="jam_kunjungan" value="{{ old('jam_kunjungan', $contact->jam_kunjungan ?? '') }}"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Diagnosa</label>
                    <input type="text" name="diagnosa" value="{{ old('diagnosa', $contact->diagnosa ?? '') }}"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-navy-700 mb-1">Grup</label>
                    <input type="text" name="grup" value="{{ old('grup', $contact->grup ?? '') }}"
                           placeholder="misal: Pasien BPJS, VIP"
                           class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-navy-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2"
                              class="w-full border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">{{ old('alamat', $contact->alamat ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit"
                        class="bg-gold-500 text-navy-950 px-6 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
                    {{ isset($contact) ? 'Update' : 'Simpan' }}
                </button>
                <a href="{{ route('contacts.index') }}"
                   class="bg-white border border-navy-200 text-navy-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
