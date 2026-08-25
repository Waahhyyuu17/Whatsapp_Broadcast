<?php

namespace App\Http\Controllers;

use App\Models\MessageTemplate;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = MessageTemplate::latest()->paginate(15);
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'body'         => 'required|string',
            'category'     => 'nullable|string|max:100',
            'variations'   => 'nullable|array',
            'variations.*' => 'nullable|string',
        ]);

        // Filter variasi kosong
        if (isset($validated['variations'])) {
            $validated['variations'] = array_values(array_filter($validated['variations']));
        }

        MessageTemplate::create($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template berhasil dibuat!');
    }

    public function edit(MessageTemplate $template)
    {
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, MessageTemplate $template)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'body'         => 'required|string',
            'category'     => 'nullable|string|max:100',
            'variations'   => 'nullable|array',
            'variations.*' => 'nullable|string',
        ]);

        if (isset($validated['variations'])) {
            $validated['variations'] = array_values(array_filter($validated['variations']));
        }

        $template->update($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template berhasil diperbarui!');
    }

    public function destroy(MessageTemplate $template)
    {
        $template->delete();

        return redirect()->route('templates.index')
            ->with('success', 'Template berhasil dihapus!');
    }

    /**
     * Hapus semua template sekaligus (campaign yang memakainya ikut terhapus)
     */
    public function destroyAll()
    {
        $count = MessageTemplate::count();
        MessageTemplate::query()->delete();

        return redirect()->route('templates.index')
            ->with('success', "{$count} template berhasil dihapus semua!");
    }

    /**
     * Preview template dengan data sampel
     */
    public function preview(Request $request, MessageTemplate $template)
    {
        $sampleData = [
            'nama'              => 'Budi Santoso',
            'no_hp'             => '08123456789',
            'nomor_rm'          => 'RM-2024-001',
            'alamat'            => 'Jl. Sudirman No. 10, Jakarta',
            'poli'              => 'Poli Umum',
            'dokter'            => 'dr. Andi Wijaya',
            'tanggal_kunjungan' => now()->addDays(3)->format('d-m-Y'),
            'jam_kunjungan'     => '09:30',
            'diagnosa'          => 'Pemeriksaan Rutin',
            'salam'             => WhatsAppService::getGreeting(),
        ];

        $rendered = $template->render($sampleData);

        return response()->json([
            'preview'      => $rendered,
            'placeholders' => $template->getPlaceholders(),
        ]);
    }
}
