<?php

namespace App\Http\Controllers;

use App\Models\Ukur;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function userReport(User $user): Response
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $logs = Ukur::where('user_id', $user->id)
            ->with('kategori')
            ->latest('id')
            ->get();

        $ukurTerkini = $logs->first();

        $pdf = Pdf::loadView('pdf.user-report', compact('user', 'logs', 'ukurTerkini'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("laporan-{$user->name}-" . now()->format('Ymd') . '.pdf');
    }

    public function allReport(): Response
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $users = User::where('role', 'pengguna')
            ->with([
                'ukur' => fn($q) => $q->latest('id')->limit(1),
                'makananSuka',
            ])
            ->get()
            ->map(function ($user) {
                $ukurTerkini = $user->ukur->first();

                $bmi = $ukurTerkini?->bmi;
                if (!$bmi)          $bmiLabel = '-';
                elseif ($bmi < 18.5) $bmiLabel = 'Kurus';
                elseif ($bmi < 25)   $bmiLabel = 'Normal';
                elseif ($bmi < 30)   $bmiLabel = 'Gemuk';
                else                 $bmiLabel = 'Obesitas';

                return (object)[
                    'name'        => $user->name,
                    'email'       => $user->email,
                    'usia'        => $user->usia,
                    'jenis_kel'   => $user->jenis_kel,
                    'bmi'         => $bmi,
                    'bmi_label'   => $bmiLabel,
                    'berat'       => $ukurTerkini?->berat,
                    'tinggi'      => $ukurTerkini?->tinggi,
                    'tensi_kon'   => $ukurTerkini?->tensi_kon,
                    'tensi_rel'   => $ukurTerkini?->tensi_rel,
                    'tgl_ukur'    => $ukurTerkini?->tgl_ukur,
                    'jumlah_suka' => $user->makananSuka->count(),
                ];
            });

        $generatedAt = now()->format('d M Y, H:i') . ' WITA';

        $pdf = Pdf::loadView('pdf.all-report', compact('users', 'generatedAt'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-semua-pengguna-' . now()->format('Ymd') . '.pdf');
    }
}
