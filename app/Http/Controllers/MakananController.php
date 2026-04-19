<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MakananController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $makanan = Makanan::with(['disukai' => fn($q) => $q->where('users.id', $userId)])
            ->get()
            ->map(fn($m) => tap($m, fn($m) => $m->disukai_user = $m->disukai->isNotEmpty()))
            ->groupBy('waktu_makan');

        $urutan = ['pagi', 'siang', 'malam', 'snack'];

        return view('makanan.index', compact('makanan', 'urutan'));
    }

    public function toggleSuka(Request $request, Makanan $makanan): JsonResponse
    {
        $user   = Auth::user();
        $disukai = $makanan->disukai()->where('users.id', $user->id)->exists();

        if ($disukai) {
            $makanan->disukai()->detach($user->id);
        } else {
            $makanan->disukai()->attach($user->id);
        }

        return response()->json([
            'disukai'      => !$disukai,
            'jumlah_suka'  => $makanan->disukai()->count(),
        ]);
    }
}
