<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Makanan;
use App\Models\Ukur;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user       = Auth::user();
        $ukurTerkini  = Ukur::where('user_id', $user->id)->latest('tgl_ukur')->first();
        $totalUkur    = Ukur::where('user_id', $user->id)->count();
        $riwayatUkur  = Ukur::where('user_id', $user->id)
            ->with('kategori')
            ->latest('id')
            ->limit(6)
            ->get();

        $trenBmi = Ukur::where('user_id', $user->id)
            ->whereIn('id', function ($sub) use ($user) {
                $sub->selectRaw('MAX(id)')
                    ->from('ukur')
                    ->where('user_id', $user->id)
                    ->groupBy('tgl_ukur');
            })
            ->orderBy('tgl_ukur')
            ->get(['tgl_ukur', 'bmi']);

        $rekomendasiMakanan = match($ukurTerkini?->kategori?->kategori_bmi) {
            'Gemuk' => Makanan::orderByRaw('lemak + karbohidrat ASC')->limit(4)->get(),
            'Kurus' => Makanan::orderBy('kalori', 'desc')->limit(4)->get(),
            default => Makanan::orderBy('protein', 'desc')->limit(4)->get(),
        };

        $tipsBlog = Blog::latest()->limit(4)->get();

        $stats = [];
        if ($user->isAdmin()) {
            $stats['total_pengguna'] = User::where('role', 'pengguna')->count();
            $stats['total_makanan']  = Makanan::count();
        }

        return view('dashboard', compact('ukurTerkini', 'totalUkur', 'riwayatUkur', 'trenBmi', 'rekomendasiMakanan', 'stats', 'tipsBlog'));
    }
}
