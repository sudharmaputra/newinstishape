<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Models\Ukur;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RekomendasiController extends Controller
{
    // Target rasio makro standar (70:15:15)
    private const TARGET = ['karbo' => 0.70, 'protein' => 0.15, 'lemak' => 0.15];

    // Porsi kalori per sesi dari total harian
    private const PORSI = ['pagi' => 0.25, 'siang' => 0.35, 'malam' => 0.30, 'snack' => 0.10];

    public function index(): View
    {
        $user        = Auth::user();
        $ukurTerkini = Ukur::where('user_id', $user->id)->with('kategori')->latest('tgl_ukur')->first();

        // Hitung skor semua makanan (server-side, ratio-based, independen dari TEE)
        $semuaMakanan = Makanan::all()->map(function ($makanan) use ($user, $ukurTerkini) {
            $karboKal   = $makanan->karbohidrat * 4;
            $proteinKal = $makanan->protein * 4;
            $lemakKal   = $makanan->lemak * 9;
            $totalKal   = $karboKal + $proteinKal + $lemakKal;

            if ($totalKal > 0) {
                $karboRatio   = $karboKal / $totalKal;
                $proteinRatio = $proteinKal / $totalKal;
                $lemakRatio   = $lemakKal / $totalKal;
            } else {
                $karboRatio = $proteinRatio = $lemakRatio = 0;
            }

            // Euclidean distance ke target 70:15:15
            $distance = sqrt(
                pow($karboRatio - self::TARGET['karbo'], 2) +
                pow($proteinRatio - self::TARGET['protein'], 2) +
                pow($lemakRatio - self::TARGET['lemak'], 2)
            );

            // Skor 0–100 (makin tinggi makin cocok)
            $skor = round((1 / (1 + $distance)) * 100, 1);

            // Secondary sort: BMI Gemuk → prefer lower kalori, Kurus → prefer higher
            $kategori = $ukurTerkini?->kategori?->kategori_bmi;
            $bonus = match($kategori) {
                'Gemuk' => max(0, (500 - $makanan->kalori) / 500) * 10,
                'Kurus' => ($makanan->kalori / 800) * 10,
                default => 0,
            };

            $makanan->skor        = $skor + $bonus;
            $makanan->karbo_ratio = round($karboRatio * 100, 1);
            $makanan->protein_ratio = round($proteinRatio * 100, 1);
            $makanan->lemak_ratio = round($lemakRatio * 100, 1);

            return $makanan;
        });

        return view('rekomendasi', [
            'ukurTerkini' => $ukurTerkini,
            'makananJson' => $semuaMakanan->values(),
            'porsi'       => self::PORSI,
            'gender'      => $user->jenis_kel ?? 'L',
            'usia'        => $user->tgl_lahir?->age ?? 0,
            'bb'          => $ukurTerkini?->berat ?? 0,
            'tb'          => $ukurTerkini ? $ukurTerkini->tinggi / 100 : 0,
        ]);
    }
}
