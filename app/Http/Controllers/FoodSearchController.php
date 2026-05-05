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

        $v = $request->validate([
            'nama_makanan'          => 'required|string|max:255',
            'waktu_makan'           => 'required|in:pagi,siang,malam',
            'per_100g'              => 'required|array',
            'per_100g.kalori'       => 'required|numeric|min:0',
            'per_100g.karbo_val'    => 'required|numeric|min:0',
            'per_100g.protein_val'  => 'required|numeric|min:0',
            'per_100g.lemak_val'    => 'required|numeric|min:0',
            'per_serving'               => 'nullable|array',
            'per_serving.sajian'        => 'required_with:per_serving|string|max:255',
            'per_serving.gram_amount'   => 'nullable|numeric|min:0',
            'per_serving.kalori'        => 'required_with:per_serving|numeric|min:0',
            'per_serving.karbo_val'     => 'required_with:per_serving|numeric|min:0',
            'per_serving.protein_val'   => 'required_with:per_serving|numeric|min:0',
            'per_serving.lemak_val'     => 'required_with:per_serving|numeric|min:0',
        ]);

        $created = 0;

        // Selalu simpan sajian Per 100g
        $p = $v['per_100g'];
        Makanan::create([
            'nama_makanan' => $v['nama_makanan'],
            'sajian'       => 'Per 100g',
            'deskripsi'    => "Per 100g: Karbo {$p['karbo_val']}g, Protein {$p['protein_val']}g, Lemak {$p['lemak_val']}g",
            'kalori'       => $p['kalori'],
            'energi'       => (int) $p['kalori'],
            'karbohidrat'  => $this->classify($p['karbo_val'],   'karbo'),
            'protein'      => $this->classify($p['protein_val'], 'protein'),
            'lemak'        => $this->classify($p['lemak_val'],   'lemak'),
            'waktu_makan'  => $v['waktu_makan'],
            'user_id'      => auth()->id(),
        ]);
        $created++;

        // Simpan sajian per serving jika berbeda dari 100g
        if (!empty($v['per_serving'])) {
            $s    = $v['per_serving'];
            $gram = (float) ($s['gram_amount'] ?? 0);

            // Normalisasi ke per-100g untuk klasifikasi (sama dengan logika di frontend)
            $f = ($gram > 0) ? 100 / $gram : 1;
            Makanan::create([
                'nama_makanan' => $v['nama_makanan'],
                'sajian'       => $s['sajian'],
                'deskripsi'    => "Per sajian ({$s['sajian']}): Karbo {$s['karbo_val']}g, Protein {$s['protein_val']}g, Lemak {$s['lemak_val']}g",
                'kalori'       => $s['kalori'],
                'energi'       => (int) $s['kalori'],
                'karbohidrat'  => $this->classify($s['karbo_val']   * $f, 'karbo'),
                'protein'      => $this->classify($s['protein_val'] * $f, 'protein'),
                'lemak'        => $this->classify($s['lemak_val']   * $f, 'lemak'),
                'waktu_makan'  => $v['waktu_makan'],
                'user_id'      => auth()->id(),
            ]);
            $created++;
        }

        $label = $created === 2 ? '2 sajian' : '1 sajian';

        return response()->json([
            'success' => true,
            'message' => "{$v['nama_makanan']} berhasil ditambahkan ({$label}) ke menu {$v['waktu_makan']}.",
        ]);
    }

    private function classify(float $v, string $type): string
    {
        return match($type) {
            'karbo'   => $v < 10  ? 'Rendah' : ($v <= 25 ? 'Sedang' : 'Tinggi'),
            'protein' => $v < 5   ? 'Rendah' : ($v <= 10 ? 'Sedang' : 'Tinggi'),
            'lemak'   => $v < 3   ? 'Rendah' : ($v <= 10 ? 'Sedang' : 'Tinggi'),
            default   => 'Sedang',
        };
    }
}
