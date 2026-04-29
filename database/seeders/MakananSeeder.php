<?php

namespace Database\Seeders;

use App\Models\Makanan;
use App\Models\User;
use Illuminate\Database\Seeder;

class MakananSeeder extends Seeder
{
    // Aturan klasifikasi (sama dengan FatSecretService)
    private function kelasProtein(float $g): string
    {
        return $g < 5 ? 'Rendah' : ($g <= 10 ? 'Sedang' : 'Tinggi');
    }

    private function kelasKarbo(float $g): string
    {
        return $g < 10 ? 'Rendah' : ($g <= 25 ? 'Sedang' : 'Tinggi');
    }

    private function kelasLemak(float $g): string
    {
        return $g < 3 ? 'Rendah' : ($g <= 10 ? 'Sedang' : 'Tinggi');
    }

    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        // Data nutrisi per 100g (protein, lemak, karbo dalam gram)
        $data = [
            // --- PAGI ---
            // protein=12→Tinggi | lemak=7.2→Sedang | karbo=49→Tinggi
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Oatmeal Susu',
             'deskripsi' => 'Sarapan kaya serat dan energi kompleks',
             'kalori' => 305, 'prot' => 12.0, 'lemak' => 7.2, 'karbo' => 49.0],

            // protein=12.5→Tinggi | lemak=14→Tinggi | karbo=1.5→Rendah
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Telur Dadar',
             'deskripsi' => 'Protein tinggi, mudah dibuat',
             'kalori' => 185, 'prot' => 12.5, 'lemak' => 14.0, 'karbo' => 1.5],

            // protein=7→Sedang | lemak=13→Tinggi | karbo=35→Tinggi
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Roti Gandum + Alpukat',
             'deskripsi' => 'Lemak sehat dan karbohidrat kompleks',
             'kalori' => 280, 'prot' => 7.0, 'lemak' => 13.0, 'karbo' => 35.0],

            // protein=10→Sedang | lemak=5→Sedang | karbo=42→Tinggi
            ['waktu_makan' => 'pagi',  'nama_makanan' => 'Yogurt Granola',
             'deskripsi' => 'Probiotik dan serat untuk pencernaan',
             'kalori' => 250, 'prot' => 10.0, 'lemak' => 5.0, 'karbo' => 42.0],

            // --- SIANG ---
            // protein=28→Tinggi | lemak=9→Sedang | karbo=58→Tinggi
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Nasi Merah + Ayam',
             'deskripsi' => 'Karbohidrat kompleks dengan protein tinggi',
             'kalori' => 420, 'prot' => 28.0, 'lemak' => 9.0, 'karbo' => 58.0],

            // protein=31→Tinggi | lemak=3.6→Sedang | karbo=0→Rendah
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Dada Ayam Rebus',
             'deskripsi' => 'Sumber protein tinggi rendah lemak',
             'kalori' => 165, 'prot' => 31.0, 'lemak' => 3.6, 'karbo' => 0.0],

            // protein=26→Tinggi | lemak=5.5→Sedang | karbo=52→Tinggi
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Ikan Tuna + Nasi',
             'deskripsi' => 'Tinggi protein omega-3 dan karbohidrat seimbang',
             'kalori' => 380, 'prot' => 26.0, 'lemak' => 5.5, 'karbo' => 52.0],

            // protein=22→Tinggi | lemak=11→Tinggi | karbo=18→Sedang
            ['waktu_makan' => 'siang', 'nama_makanan' => 'Tahu Tempe Bakar',
             'deskripsi' => 'Protein nabati lengkap rendah lemak',
             'kalori' => 270, 'prot' => 22.0, 'lemak' => 11.0, 'karbo' => 18.0],

            // --- MALAM ---
            // protein=18→Tinggi | lemak=6→Sedang | karbo=22→Sedang
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Sup Ayam Sayuran',
             'deskripsi' => 'Rendah kalori, tinggi serat dan protein',
             'kalori' => 220, 'prot' => 18.0, 'lemak' => 6.0, 'karbo' => 22.0],

            // protein=12→Tinggi | lemak=7→Sedang | karbo=18→Sedang
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Tumis Brokoli Tahu',
             'deskripsi' => 'Rendah lemak kaya antioksidan',
             'kalori' => 180, 'prot' => 12.0, 'lemak' => 7.0, 'karbo' => 18.0],

            // protein=28→Tinggi | lemak=5→Sedang | karbo=15→Sedang
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Ikan Kukus + Sayur',
             'deskripsi' => 'Protein omega-3 dan serat, rendah lemak',
             'kalori' => 240, 'prot' => 28.0, 'lemak' => 5.0, 'karbo' => 15.0],

            // protein=20→Tinggi | lemak=4→Sedang | karbo=12→Sedang
            ['waktu_makan' => 'malam', 'nama_makanan' => 'Salad Tuna Sayur',
             'deskripsi' => 'Sangat rendah kalori, tinggi protein dan serat',
             'kalori' => 160, 'prot' => 20.0, 'lemak' => 4.0, 'karbo' => 12.0],

        ];

        foreach ($data as $item) {
            Makanan::create([
                'user_id'     => $admin->id,
                'waktu_makan' => $item['waktu_makan'],
                'nama_makanan'=> $item['nama_makanan'],
                'deskripsi'   => $item['deskripsi'],
                'kalori'      => $item['kalori'],
                'energi'      => $item['kalori'],
                'protein'     => $this->kelasProtein($item['prot']),
                'lemak'       => $this->kelasLemak($item['lemak']),
                'karbohidrat' => $this->kelasKarbo($item['karbo']),
            ]);
        }
    }
}
