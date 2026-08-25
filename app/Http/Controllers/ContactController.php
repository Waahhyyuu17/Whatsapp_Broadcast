<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Imports\ContactsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama', 'like', "%{$s}%")
                  ->orWhere('no_hp', 'like', "%{$s}%")
                  ->orWhere('nomor_rm', 'like', "%{$s}%");
            });
        }

        if ($request->filled('grup')) {
            $query->where('grup', $request->grup);
        }

        $contacts = $query->latest()->paginate(20);
        $groups   = Contact::whereNotNull('grup')->distinct()->pluck('grup');

        return view('contacts.index', compact('contacts', 'groups'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'no_hp'             => 'required|string|max:20',
            'nomor_rm'          => 'nullable|string|max:50',
            'alamat'            => 'nullable|string|max:500',
            'poli'              => 'nullable|string|max:100',
            'dokter'            => 'nullable|string|max:100',
            'tanggal_kunjungan' => 'nullable|date',
            'jam_kunjungan'     => 'nullable|string|max:10',
            'diagnosa'          => 'nullable|string|max:255',
            'grup'              => 'nullable|string|max:100',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.index')
            ->with('success', 'Kontak berhasil ditambahkan!');
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'no_hp'             => 'required|string|max:20',
            'nomor_rm'          => 'nullable|string|max:50',
            'alamat'            => 'nullable|string|max:500',
            'poli'              => 'nullable|string|max:100',
            'dokter'            => 'nullable|string|max:100',
            'tanggal_kunjungan' => 'nullable|date',
            'jam_kunjungan'     => 'nullable|string|max:10',
            'diagnosa'          => 'nullable|string|max:255',
            'grup'              => 'nullable|string|max:100',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')
            ->with('success', 'Kontak berhasil diperbarui!');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Kontak berhasil dihapus!');
    }

    /**
     * Hapus semua kontak sekaligus
     */
    public function destroyAll()
    {
        $count = Contact::count();
        Contact::query()->delete();

        return redirect()->route('contacts.index')
            ->with('success', "{$count} kontak berhasil dihapus semua!");
    }

    /**
     * Import kontak dari file Excel/CSV
     */
    public function importForm()
    {
        return view('contacts.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
            'grup' => 'nullable|string|max:100',
        ]);

        try {
            Excel::import(new ContactsImport($request->grup), $request->file('file'));

            return redirect()->route('contacts.index')
                ->with('success', 'Kontak berhasil diimport!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
}
