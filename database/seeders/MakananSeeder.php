<?php

namespace Database\Seeders;

use App\Models\Makanan;
use App\Models\User;
use Illuminate\Database\Seeder;

class MakananSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        $data = [
            // --- PAGI ---
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Oatmeal Susu',        'deskripsi' => 'Sarapan kaya serat dan energi kompleks',           'energi' => 305, 'kalori' => 305, 'protein' => 12.0, 'lemak' => 7.2,  'karbohidrat' => 49.0],
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Telur Dadar',          'deskripsi' => 'Protein tinggi, mudah dibuat',                      'energi' => 185, 'kalori' => 185, 'protein' => 12.5, 'lemak' => 14.0, 'karbohidrat' => 1.5],
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Roti Gandum + Alpukat','deskripsi' => 'Lemak sehat dan karbohidrat kompleks',              'energi' => 280, 'kalori' => 280, 'protein' => 7.0,  'lemak' => 13.0, 'karbohidrat' => 35.0],
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Yogurt Granola',       'deskripsi' => 'Probiotik dan serat untuk pencernaan',              'energi' => 250, 'kalori' => 250, 'protein' => 10.0, 'lemak' => 5.0,  'karbohidrat' => 42.0],

            // --- SIANG ---
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Nasi Merah + Ayam',   'deskripsi' => 'Karbohidrat kompleks dengan protein tinggi',        'energi' => 420, 'kalori' => 420, 'protein' => 28.0, 'lemak' => 9.0,  'karbohidrat' => 58.0],
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Dada Ayam Rebus',     'deskripsi' => 'Sumber protein tinggi rendah lemak',                'energi' => 165, 'kalori' => 165, 'protein' => 31.0, 'lemak' => 3.6,  'karbohidrat' => 0.0],
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Ikan Tuna + Nasi',    'deskripsi' => 'Tinggi protein omega-3 dan karbohidrat seimbang',   'energi' => 380, 'kalori' => 380, 'protein' => 26.0, 'lemak' => 5.5,  'karbohidrat' => 52.0],
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Tahu Tempe Bakar',    'deskripsi' => 'Protein nabati lengkap rendah lemak',               'energi' => 270, 'kalori' => 270, 'protein' => 22.0, 'lemak' => 11.0, 'karbohidrat' => 18.0],

            // --- MALAM ---
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Sup Ayam Sayuran',    'deskripsi' => 'Rendah kalori, tinggi serat dan protein',           'energi' => 220, 'kalori' => 220, 'protein' => 18.0, 'lemak' => 6.0,  'karbohidrat' => 22.0],
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Tumis Brokoli Tahu',  'deskripsi' => 'Rendah lemak kaya antioksidan',                    'energi' => 180, 'kalori' => 180, 'protein' => 12.0, 'lemak' => 7.0,  'karbohidrat' => 18.0],
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Ikan Kukus + Sayur',  'deskripsi' => 'Protein omega-3 dan serat, rendah lemak',           'energi' => 240, 'kalori' => 240, 'protein' => 28.0, 'lemak' => 5.0,  'karbohidrat' => 15.0],
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Salad Tuna Sayur',    'deskripsi' => 'Sangat rendah kalori, tinggi protein dan serat',    'energi' => 160, 'kalori' => 160, 'protein' => 20.0, 'lemak' => 4.0,  'karbohidrat' => 12.0],

            // --- SNACK ---
            ['waktu_makan' => 'snack', 'nama_makanan' => 'Pisang',              'deskripsi' => 'Energi cepat, kaya kalium',                        'energi' => 89,  'kalori' => 89,  'protein' => 1.1,  'lemak' => 0.3,  'karbohidrat' => 23.0],
            ['waktu_makan' => 'snack', 'nama_makanan' => 'Kacang Almond',       'deskripsi' => 'Lemak sehat, protein, dan serat',                  'energi' => 164, 'kalori' => 164, 'protein' => 6.0,  'lemak' => 14.0, 'karbohidrat' => 6.0],
            ['waktu_makan' => 'snack', 'nama_makanan' => 'Telur Rebus',         'deskripsi' => 'Protein lengkap untuk penahan lapar',              'energi' => 78,  'kalori' => 78,  'protein' => 6.5,  'lemak' => 5.5,  'karbohidrat' => 0.5],
            ['waktu_makan' => 'snack', 'nama_makanan' => 'Apel',                'deskripsi' => 'Kaya serat dan antioksidan alami',                 'energi' => 52,  'kalori' => 52,  'protein' => 0.3,  'lemak' => 0.2,  'karbohidrat' => 14.0],
        ];

        foreach ($data as $item) {
            Makanan::create([...$item, 'energi' => $item['kalori'], 'user_id' => $admin->id]);
        }
    }
}
