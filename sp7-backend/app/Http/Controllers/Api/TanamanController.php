<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tanaman;

class TanamanController extends Controller
{
    public function index()
    {
        $tanaman = Tanaman::query()
            ->orderBy('nama')
            ->get(['id', 'nama', 'deskripsi', 'gambar', 'harga', 'cara_perawatan']);

        return response()->json($tanaman);
    }
}

