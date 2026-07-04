<?php

namespace Database\Seeders;

use App\Models\Pertanyaan;
use Illuminate\Database\Seeder;

class PertanyaanSeeder extends Seeder
{
    public function run(): void
    {
        $pertanyaans = [
            ['kode' => 'P1', 'teks' => 'Di mana tanaman akan diletakkan?', 'urutan' => 1],
            ['kode' => 'P2', 'teks' => 'Seberapa banyak cahaya yang tersedia?', 'urutan' => 2],
            ['kode' => 'P3', 'teks' => 'Seberapa sering Anda bisa menyiram?', 'urutan' => 3],
            ['kode' => 'P4', 'teks' => 'Berapa budget pembelian tanaman?', 'urutan' => 4],
        ];

        foreach ($pertanyaans as $pertanyaan) {
            Pertanyaan::updateOrCreate(
                ['kode' => $pertanyaan['kode']],
                $pertanyaan
            );
        }
    }
}
