<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Models\Ukur;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RekomendasiController extends Controller
{
    // Porsi kalori per sesi dari total harian
    private const PORSI = ['pagi' => 0.30, 'siang' => 0.40, 'malam' => 0.30];

    public function index(): View
    {
        $user        = Auth::user();
        $ukurTerkini = Ukur::where('user_id', $user->id)->with('kategori')->latest('tgl_ukur')->first();

        $sukaIds = $user->makananSuka()->pluck('makanan_id')->flip();

        $semuaMakanan = Makanan::all()->map(fn($m) => [
            'id'          => $m->id,
            'nama_makanan'=> $m->nama_makanan,
            'deskripsi'   => $m->deskripsi,
            'kalori'      => (float) $m->kalori,
            'protein'     => $m->protein,
            'karbohidrat' => $m->karbohidrat,
            'lemak'       => $m->lemak,
            'waktu_makan' => $m->waktu_makan,
            'sajian'      => $m->sajian,
            'disukai'     => $sukaIds->has($m->id),
        ]);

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
