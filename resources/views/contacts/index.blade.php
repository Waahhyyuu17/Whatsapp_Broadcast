@extends('layouts.app')
@section('title', 'Kelola Kontak')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    {{-- Search & Filter --}}
    <form method="GET" class="flex gap-2 items-center flex-wrap">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, no HP, No RM"
               class="border border-navy-200 rounded-lg px-4 py-2 text-sm w-64 focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
        <select name="grup" class="border border-navy-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gold-300 focus:border-gold-400 focus:outline-none">
            <option value="">Semua Grup</option>
            @foreach($groups as $g)
                <option value="{{ $g }}" {{ request('grup') === $g ? 'selected' : '' }}>{{ $g }}</option>
            @endforeach
        </select>
        <button class="bg-navy-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-navy-700 transition">
            Cari
        </button>
    </form>

    <div class="flex gap-2">
        @if($contacts->total() > 0)
        <form action="{{ route('contacts.destroyAll') }}" method="POST"
              onsubmit="return confirm('Hapus SEMUA kontak? Tindakan ini tidak bisa dibatalkan.')">
            @csrf @method('DELETE')
            <button class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-50 transition">
                Hapus Semua
            </button>
        </form>
        @endif
        <a href="{{ route('contacts.import.form') }}"
           class="bg-white border border-navy-200 text-navy-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-navy-50 transition">
            Import Excel / CSV
        </a>
        <a href="{{ route('contacts.create') }}"
           class="bg-gold-500 text-navy-950 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gold-400 transition">
            Tambah Kontak
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-navy-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-navy-50">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">#</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Nama</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">No HP</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">No RM</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Poli</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Dokter</th>
                    <th class="text-left px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Grup</th>
                    <th class="text-right px-4 py-3 font-medium text-navy-500 text-xs uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-navy-50">
                @forelse($contacts as $i => $contact)
                <tr class="hover:bg-navy-50/60">
                    <td class="px-4 py-3 text-navy-400 whitespace-nowrap">{{ $contacts->firstItem() + $i }}</td>
                    <td class="px-4 py-3 font-medium text-navy-800 whitespace-nowrap max-w-[180px] truncate" title="{{ $contact->nama }}">{{ $contact->nama }}</td>
                    <td class="px-4 py-3 text-navy-600 whitespace-nowrap">{{ $contact->no_hp }}</td>
                    <td class="px-4 py-3 text-navy-600 whitespace-nowrap">{{ $contact->nomor_rm ?? '-' }}</td>
                    <td class="px-4 py-3 text-navy-600 whitespace-nowrap max-w-[140px] truncate" title="{{ $contact->poli ?? '' }}">{{ $contact->poli ?? '-' }}</td>
                    <td class="px-4 py-3 text-navy-600 whitespace-nowrap max-w-[160px] truncate" title="{{ $contact->dokter ?? '' }}">{{ $contact->dokter ?? '-' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($contact->grup)
                            <span class="inline-block px-2 py-0.5 bg-gold-50 text-gold-700 border border-gold-200 rounded-full text-xs whitespace-nowrap">{{ $contact->grup }}</span>
                        @else
                            <span class="text-navy-300">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-3 whitespace-nowrap">
                        <a href="{{ route('contacts.edit', $contact) }}" class="text-navy-600 hover:text-gold-600 font-medium">Edit</a>
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus kontak ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:text-red-700 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-navy-400">
                        Belum ada kontak. <a href="{{ route('contacts.create') }}" class="text-gold-600 hover:underline">Tambah sekarang</a>
                        atau <a href="{{ route('contacts.import.form') }}" class="text-gold-600 hover:underline">import dari Excel</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-4 py-3 border-t border-navy-100">
        {{ $contacts->withQueryString()->links() }}
    </div>
</div>
@endsection
