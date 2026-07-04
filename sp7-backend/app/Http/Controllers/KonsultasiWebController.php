<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Pertanyaan;
use App\Models\Tanaman;
use App\Services\TanamanHiasExpertSystem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KonsultasiWebController extends Controller
{
    public function index(): View
    {
        return view('tanaman-hias.index', [
            'pertanyaans' => Pertanyaan::query()
                ->with(['pilihanJawabans' => fn ($query) => $query->orderBy('urutan')])
                ->orderBy('urutan')
                ->get(),
            'tanamans' => Tanaman::query()->orderBy('nama')->get(),
            'riwayat' => Konsultasi::query()
                ->with('hasilTanaman')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    public function store(Request $request, TanamanHiasExpertSystem $expertSystem): RedirectResponse
    {
        $validated = $request->validate([
            'jawaban' => ['required', 'array', 'min:1'],
            'jawaban.*' => ['required', 'integer', 'exists:pilihan_jawabans,id'],
        ]);

        $konsultasi = $expertSystem->createKonsultasi($validated['jawaban']);

        return redirect()->route('konsultasi.hasil', $konsultasi);
    }

    public function show(Konsultasi $konsultasi): View
    {
        return view('tanaman-hias.hasil', [
            'konsultasi' => $konsultasi->load(['hasilTanaman', 'details.pertanyaan', 'details.pilihanJawaban']),
        ]);
    }
}
