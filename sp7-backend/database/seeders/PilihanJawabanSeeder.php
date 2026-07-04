<?php

namespace Database\Seeders;

use App\Models\Pertanyaan;
use App\Models\PilihanJawaban;
use Illuminate\Database\Seeder;

class PilihanJawabanSeeder extends Seeder
{
    public function run(): void
    {
        $pilihanByPertanyaan = [
            'P1' => [
                ['kode' => 'P1A', 'jawaban' => 'Indoor', 'urutan' => 1],
                ['kode' => 'P1B', 'jawaban' => 'Outdoor', 'urutan' => 2],
                ['kode' => 'P1C', 'jawaban' => 'Meja kerja', 'urutan' => 3],
            ],
            'P2' => [
                ['kode' => 'P2A', 'jawaban' => 'Cahaya rendah', 'urutan' => 1],
                ['kode' => 'P2B', 'jawaban' => 'Cahaya sedang', 'urutan' => 2],
                ['kode' => 'P2C', 'jawaban' => 'Cahaya terang', 'urutan' => 3],
            ],
            'P3' => [
                ['kode' => 'P3A', 'jawaban' => 'Jarang', 'urutan' => 1],
                ['kode' => 'P3B', 'jawaban' => 'Sedang', 'urutan' => 2],
            ],
            'P4' => [
                ['kode' => 'P4A', 'jawaban' => 'Di bawah Rp50.000', 'urutan' => 1],
                ['kode' => 'P4B', 'jawaban' => 'Rp50.000 ke atas', 'urutan' => 2],
            ],
        ];

        foreach ($pilihanByPertanyaan as $kodePertanyaan => $pilihans) {
            $pertanyaan = Pertanyaan::where('kode', $kodePertanyaan)->firstOrFail();

            foreach ($pilihans as $pilihan) {
                PilihanJawaban::updateOrCreate(
                    [
                        'pertanyaan_id' => $pertanyaan->id,
                        'kode' => $pilihan['kode'],
                    ],
                    $pilihan + ['pertanyaan_id' => $pertanyaan->id]
                );
            }
        }
    }
}
