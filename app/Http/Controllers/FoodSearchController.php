<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Services\FatSecretService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodSearchController extends Controller
{
    public function __construct(private FatSecretService $fatSecret) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $query   = $request->get('q', 'nasi');
        $page    = max(0, (int) $request->get('page', 0));
        $perPage = 20;

        $result = $this->fatSecret->search($query, $page, $perPage);

        $totalPages = $result['total'] > 0
            ? (int) ceil($result['total'] / $perPage)
            : 1;

        return view('admin.food-search', [
            'foods'       => $result['foods'],
            'total'       => $result['total'],
            'currentPage' => $result['page'],
            'totalPages'  => $totalPages,
            'perPage'     => $perPage,
            'query'       => $query,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'kalori'       => 'required|numeric|min:0',
            'lemak'        => 'required|numeric|min:0',
            'protein'      => 'required|numeric|min:0',
            'karbohidrat'  => 'required|numeric|min:0',
            'waktu_makan'  => 'required|in:pagi,siang,malam,snack',
        ]);

        $makanan = Makanan::create([
            ...$data,
            'energi'  => $data['kalori'],
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "{$makanan->nama_makanan} berhasil ditambahkan ke menu {$makanan->waktu_makan}.",
        ]);
    }
}
