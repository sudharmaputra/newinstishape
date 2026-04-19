<?php

namespace App\Http\Controllers;

use App\Models\Ukur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $user        = Auth::user();
        $ukurTerkini = Ukur::where('user_id', $user->id)
            ->with('kategori')
            ->latest('tgl_ukur')
            ->first();

        $logUkur = Ukur::where('user_id', $user->id)
            ->whereIn('id', function ($sub) use ($user) {
                $sub->selectRaw('MAX(id)')
                    ->from('ukur')
                    ->where('user_id', $user->id)
                    ->groupBy('tgl_ukur');
            })
            ->orderBy('tgl_ukur')
            ->get(['tgl_ukur', 'berat', 'tinggi', 'bmi', 'tensi_kon', 'tensi_rel']);

        $logSemua = Ukur::where('user_id', $user->id)
            ->with('kategori')
            ->latest('id')
            ->paginate(10);

        return view('monitoring', compact('ukurTerkini', 'logUkur', 'logSemua'));
    }
}
