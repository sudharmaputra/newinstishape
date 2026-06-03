<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Ukur;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $kurus    = Kategori::where('kategori_bmi', 'Kurus')->first();
        $normal   = Kategori::where('kategori_bmi', 'Normal')->first();
        $gemuk    = Kategori::where('kategori_bmi', 'Gemuk')->first();
        $obesitas = Kategori::where('kategori_bmi', 'Obesitas')->first();

        // 5 pengguna dengan profil beragam (L/P, usia, dan kategori BMI berbeda)
        $pengguna = [
            [
                // Gemuk → sedang turun berat badan
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Andi Pratama',
                    'email'     => 'andi@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '081234567891',
                    'jenis_kel' => 'L',
                    'tgl_lahir' => '1998-05-15',
                    'alamat'    => 'Jl. Merdeka No. 5, Jakarta',
                    'jabatan'   => 'Karyawan Swasta',
                ],
                'tinggi'    => 170,
                'berat_awal'=> 86.0,   // BMI ≈ 29.8 → Gemuk
                'tren'      => -0.16,  // turun ~3 kg dalam 20 hari
                'tensi_kon' => 135,
                'tensi_rel' => 88,
            ],
            [
                // Normal → stabil
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Sari Dewi',
                    'email'     => 'sari@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '082345678901',
                    'jenis_kel' => 'P',
                    'tgl_lahir' => '2002-08-20',
                    'alamat'    => 'Jl. Kenanga No. 8, Bandung',
                    'jabatan'   => 'Mahasiswi',
                ],
                'tinggi'    => 160,
                'berat_awal'=> 55.0,   // BMI ≈ 21.5 → Normal
                'tren'      => -0.02,  // stabil
                'tensi_kon' => 115,
                'tensi_rel' => 72,
            ],
            [
                // Kurus → sedang naik berat badan
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Bima Wijaya',
                    'email'     => 'bima@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '083456789012',
                    'jenis_kel' => 'L',
                    'tgl_lahir' => '1991-03-10',
                    'alamat'    => 'Jl. Pahlawan No. 22, Surabaya',
                    'jabatan'   => 'Wiraswasta',
                ],
                'tinggi'    => 178,
                'berat_awal'=> 55.0,   // BMI ≈ 17.3 → Kurus
                'tren'      => 0.10,   // naik ~2 kg dalam 20 hari
                'tensi_kon' => 110,
                'tensi_rel' => 68,
            ],
            [
                // Gemuk → sedang turun berat badan
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Rizka Amalia',
                    'email'     => 'rizka@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '084567890123',
                    'jenis_kel' => 'P',
                    'tgl_lahir' => '1996-11-30',
                    'alamat'    => 'Jl. Dahlia No. 3, Semarang',
                    'jabatan'   => 'Guru',
                ],
                'tinggi'    => 158,
                'berat_awal'=> 72.0,   // BMI ≈ 28.8 → Gemuk
                'tren'      => -0.10,  // turun ~2 kg dalam 20 hari
                'tensi_kon' => 132,
                'tensi_rel' => 85,
            ],
            [
                // Normal → stabil
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Doni Saputra',
                    'email'     => 'doni@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '085678901234',
                    'jenis_kel' => 'L',
                    'tgl_lahir' => '2004-01-25',
                    'alamat'    => 'Jl. Melati No. 17, Yogyakarta',
                    'jabatan'   => 'Mahasiswa',
                ],
                'tinggi'    => 178,
                'berat_awal'=> 75.0,   // BMI ≈ 23.7 → Normal
                'tren'      => -0.02,  // stabil
                'tensi_kon' => 120,
                'tensi_rel' => 75,
            ],
            [
                // Obesitas → sedang turun berat badan
                'user' => [
                    'role'      => 'pengguna',
                    'name'      => 'Hendra Kusuma',
                    'email'     => 'hendra@instishape.com',
                    'password'  => Hash::make('password'),
                    'no_telp'   => '086789012345',
                    'jenis_kel' => 'L',
                    'tgl_lahir' => '1985-07-12',
                    'alamat'    => 'Jl. Anggrek No. 9, Medan',
                    'jabatan'   => 'Pegawai Negeri',
                ],
                'tinggi'    => 165,
                'berat_awal'=> 92.0,   // BMI ≈ 33.8 → Obesitas
                'tren'      => -0.20,  // turun ~4 kg dalam 20 hari
                'tensi_kon' => 145,
                'tensi_rel' => 92,
            ],
        ];

        foreach ($pengguna as $p) {
            $user        = User::create($p['user']);
            $tinggi      = $p['tinggi'];
            $tinggiMeter = $tinggi / 100;

            // 20 hari terakhir: 10 April → 29 April 2026
            for ($day = 0; $day < 20; $day++) {
                $tanggal = Carbon::parse('2026-04-10')->addDays($day)->toDateString();

                // Variasi harian kecil agar data terasa natural (±0.3 kg)
                $variasiKg = rand(-3, 3) / 10;
                $berat     = round($p['berat_awal'] + ($p['tren'] * $day) + $variasiKg, 1);
                $bmi       = round($berat / ($tinggiMeter ** 2), 2);

                $kategori = match(true) {
                    $bmi < 18.5 => $kurus,
                    $bmi < 25   => $normal,
                    $bmi < 30   => $gemuk,
                    default     => $obesitas,
                };

                // Variasi harian tensi ±3 / ±2 mmHg
                $tensiKon = $p['tensi_kon'] + rand(-3, 3);
                $tensiRel = $p['tensi_rel'] + rand(-2, 2);

                Ukur::create([
                    'user_id'     => $user->id,
                    'tgl_ukur'    => $tanggal,
                    'berat'       => $berat,
                    'tinggi'      => $tinggi,
                    'tensi_kon'   => $tensiKon,
                    'tensi_rel'   => $tensiRel,
                    'bmi'         => $bmi,
                    'kategori_id' => $kategori->id,
                ]);
            }
        }
    }
}
