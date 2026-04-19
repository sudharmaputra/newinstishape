<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $pengguna = User::where('role', 'pengguna')
            ->with([
                'ukur' => fn($q) => $q->latest('id')->limit(1),
                'makananSuka',
            ])
            ->get()
            ->map(function ($user) {
                $ukurTerkini = $user->ukur->first();
                return [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'usia'          => $user->usia,
                    'jenis_kel'     => $user->jenis_kel,
                    'bmi'           => $ukurTerkini?->bmi,
                    'berat'         => $ukurTerkini?->berat,
                    'tensi_kon'     => $ukurTerkini?->tensi_kon,
                    'tensi_rel'     => $ukurTerkini?->tensi_rel,
                    'tgl_ukur'      => $ukurTerkini?->tgl_ukur,
                    'jumlah_suka'   => $user->makananSuka->count(),
                ];
            });

        return view('admin.pengguna', compact('pengguna'));
    }
}
