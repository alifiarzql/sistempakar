<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Services\TanamanHiasExpertSystem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function __construct(private readonly TanamanHiasExpertSystem $expertSystem)
    {
    }

    public function index(): JsonResponse
    {
        $konsultasi = Konsultasi::query()
            ->with(['hasilTanaman', 'details.pertanyaan', 'details.pilihanJawaban'])
            ->latest()
            ->get();

        return response()->json($konsultasi);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jawaban' => ['required', 'array', 'min:1'],
            'jawaban.*' => ['required'],
        ]);

        $konsultasi = $this->expertSystem->createKonsultasi(
            $validated['jawaban'],
            $request->user()?->id
        );

        return response()->json(
            $konsultasi,
            201
        );
    }

    public function show(string $id): JsonResponse
    {
        $konsultasi = Konsultasi::query()
            ->with(['hasilTanaman', 'details.pertanyaan', 'details.pilihanJawaban'])
            ->findOrFail($id);

        return response()->json($konsultasi);
    }
}
