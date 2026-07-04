<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use Illuminate\Database\Seeder;

class TanamanSeeder extends Seeder
{
    public function run(): void
    {
        $tanamans = [
            [
                'nama' => 'Lidah Mertua',
                'deskripsi' => 'Tanaman hias yang kuat untuk ruangan dan cocok untuk pemula.',
                'gambar' => null,
                'harga' => 45000,
                'cara_perawatan' => 'Letakkan di area terang tidak langsung dan siram saat media tanam kering.',
            ],
            [
                'nama' => 'Sirih Gading',
                'deskripsi' => 'Tanaman rambat indoor yang mudah tumbuh dan toleran cahaya sedang.',
                'gambar' => null,
                'harga' => 35000,
                'cara_perawatan' => 'Siram 1-2 kali seminggu dan pangkas sulur jika terlalu panjang.',
            ],
            [
                'nama' => 'Kaktus Mini',
                'deskripsi' => 'Tanaman kecil untuk meja yang cocok di tempat terang dan minim penyiraman.',
                'gambar' => null,
                'harga' => 25000,
                'cara_perawatan' => 'Berikan sinar terang dan siram sedikit setiap 2-3 minggu.',
            ],
        ];

        foreach ($tanamans as $tanaman) {
            Tanaman::updateOrCreate(
                ['nama' => $tanaman['nama']],
                $tanaman
            );
        }
    }
}
