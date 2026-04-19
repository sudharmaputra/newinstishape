<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Ukur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $pengguna = User::create([
            'role'      => 'pengguna',
            'name'      => 'Budi Santoso',
            'email'     => 'budi@instishape.com',
            'password'  => Hash::make('password'),
            'no_telp'   => '081234567890',
            'jenis_kel' => 'L',
            'tgl_lahir' => '1994-12-24',
            'alamat'    => 'Jl. Mawar No. 12, Bandung',
            'jabatan'   => 'Karyawan',
        ]);

        $gemuk  = Kategori::where('kategori_bmi', 'Gemuk')->first();
        $normal = Kategori::where('kategori_bmi', 'Normal')->first();

        // Riwayat pengukuran — 10 data untuk grafik
        $riwayat = [
            ['tgl' => '2026-03-11', 'berat' => 85.0, 'tinggi' => 170, 'tensi_kon' => 135, 'tensi_rel' => 88],
            ['tgl' => '2026-03-18', 'berat' => 84.2, 'tinggi' => 170, 'tensi_kon' => 132, 'tensi_rel' => 86],
            ['tgl' => '2026-03-25', 'berat' => 83.5, 'tinggi' => 170, 'tensi_kon' => 130, 'tensi_rel' => 85],
            ['tgl' => '2026-04-01', 'berat' => 82.8, 'tinggi' => 170, 'tensi_kon' => 128, 'tensi_rel' => 84],
            ['tgl' => '2026-04-05', 'berat' => 82.0, 'tinggi' => 170, 'tensi_kon' => 126, 'tensi_rel' => 83],
            ['tgl' => '2026-04-08', 'berat' => 81.5, 'tinggi' => 170, 'tensi_kon' => 124, 'tensi_rel' => 82],
            ['tgl' => '2026-04-11', 'berat' => 81.0, 'tinggi' => 170, 'tensi_kon' => 123, 'tensi_rel' => 81],
            ['tgl' => '2026-04-14', 'berat' => 80.5, 'tinggi' => 170, 'tensi_kon' => 122, 'tensi_rel' => 81],
            ['tgl' => '2026-04-17', 'berat' => 80.2, 'tinggi' => 170, 'tensi_kon' => 121, 'tensi_rel' => 80],
            ['tgl' => '2026-04-19', 'berat' => 80.0, 'tinggi' => 170, 'tensi_kon' => 120, 'tensi_rel' => 80],
        ];

        foreach ($riwayat as $data) {
            $tinggiMeter = $data['tinggi'] / 100;
            $bmi         = round($data['berat'] / ($tinggiMeter ** 2), 2);
            $kategori    = $bmi > 25 ? $gemuk : $normal;

            Ukur::create([
                'user_id'     => $pengguna->id,
                'tgl_ukur'    => $data['tgl'],
                'berat'       => $data['berat'],
                'tinggi'      => $data['tinggi'],
                'tensi_kon'   => $data['tensi_kon'],
                'tensi_rel'   => $data['tensi_rel'],
                'bmi'         => $bmi,
                'kategori_id' => $kategori->id,
            ]);
        }
    }
}
