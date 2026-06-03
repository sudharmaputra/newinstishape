<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        $data = [
            [
                'kategori_bmi' => 'Kurus',
                'tips'         => 'Tingkatkan asupan kalori dengan makanan bergizi tinggi seperti kacang-kacangan, alpukat, dan protein hewani.',
            ],
            [
                'kategori_bmi' => 'Normal',
                'tips'         => 'Pertahankan pola makan seimbang dan aktivitas fisik rutin untuk menjaga berat badan ideal.',
            ],
            [
                'kategori_bmi' => 'Gemuk',
                'tips'         => 'Kurangi asupan lemak dan karbohidrat sederhana. Perbanyak konsumsi sayur, buah, dan protein tanpa lemak.',
            ],
            [
                'kategori_bmi' => 'Obesitas',
                'tips'         => 'Konsultasikan dengan dokter atau ahli gizi. Terapkan defisit kalori secara bertahap, perbanyak aktivitas fisik, dan hindari makanan tinggi gula serta lemak jenuh.',
            ],
        ];

        foreach ($data as $item) {
            Kategori::create([...$item, 'user_id' => $admin->id]);
        }
    }
}
