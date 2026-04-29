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

    public function detail(Request $request): JsonResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $foodId = $request->validate(['food_id' => 'required|string'])['food_id'];

        return response()->json($this->fatSecret->getFood($foodId));
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'nama_makanan' => 'required|string|max:255',
            'kalori'       => 'required|numeric|min:0',
            'lemak'        => 'required|in:Rendah,Sedang,Tinggi',
            'protein'      => 'required|in:Rendah,Sedang,Tinggi',
            'karbohidrat'  => 'required|in:Rendah,Sedang,Tinggi',
            'lemak_val'    => 'required|numeric|min:0',
            'protein_val'  => 'required|numeric|min:0',
            'karbo_val'    => 'required|numeric|min:0',
            'waktu_makan'  => 'required|in:pagi,siang,malam',
        ]);

        $data['deskripsi'] = "Per 100g: Karbo {$data['karbo_val']}g, Protein {$data['protein_val']}g, Lemak {$data['lemak_val']}g";

        unset($data['lemak_val'], $data['protein_val'], $data['karbo_val']);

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
