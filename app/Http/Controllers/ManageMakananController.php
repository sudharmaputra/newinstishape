<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ManageMakananController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $makanan = Makanan::withCount('disukai')
            ->with('admin')
            ->latest()
            ->paginate(15);

        return view('admin.manage-makanan.index', compact('makanan'));
    }

    public function update(Request $request, Makanan $makanan): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $request->validate(['nama_makanan' => 'required|string|max:255']);

        $makanan->update(['nama_makanan' => $request->nama_makanan]);

        return redirect()->route('admin.manage-makanan.index', ['page' => request('page')])
            ->with('success', "Nama makanan berhasil diubah menjadi \"{$makanan->nama_makanan}\".");
    }

    public function destroy(Makanan $makanan): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $makanan->disukai()->detach();
        $makanan->delete();

        return redirect()->route('admin.manage-makanan.index')
            ->with('success', "\"{$makanan->nama_makanan}\" berhasil dihapus.");
    }

    public function report(): Response
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $makanan = Makanan::withCount('disukai')
            ->with('admin')
            ->orderBy('waktu_makan')
            ->orderByDesc('disukai_count')
            ->get();

        $totalFavorit = $makanan->sum('disukai_count');
        $generatedAt  = now()->format('d M Y, H:i') . ' WITA';

        $pdf = Pdf::loadView('pdf.makanan-report', compact('makanan', 'totalFavorit', 'generatedAt'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-makanan-' . now()->format('Ymd') . '.pdf');
    }
}
