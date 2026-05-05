<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class FatSecretService
{
    private string $tokenUrl = 'https://oauth.fatsecret.com/connect/token';
    private string $apiUrl   = 'https://platform.fatsecret.com/rest';

    private function token(): string
    {
        return Cache::remember('fatsecret_token', 82800, function () {
            $res = Http::asForm()
                ->withBasicAuth(
                    config('services.fatsecret.client_id'),
                    config('services.fatsecret.client_secret')
                )
                ->post($this->tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'scope'      => 'basic',
                ]);

            return $res->json('access_token');
        });
    }

    public function search(string $query = 'nasi', int $page = 0, int $perPage = 20): array
    {
        $res = Http::withToken($this->token())
            ->get("{$this->apiUrl}/foods/search/v1", [
                'search_expression' => $query,
                'page_number'       => $page,
                'max_results'       => $perPage,
                'format'            => 'json',
            ]);

        $data  = $res->json('foods') ?? [];
        $raw   = $data['food'] ?? [];

        // FatSecret returns object (not array) when only 1 result
        if (isset($raw['food_id'])) {
            $raw = [$raw];
        }

        return [
            'foods'    => collect($raw)->map(fn($f) => $this->parse($f))->values(),
            'total'    => (int) ($data['total_results'] ?? 0),
            'page'     => (int) ($data['page_number'] ?? 0),
            'per_page' => (int) ($data['max_results'] ?? $perPage),
        ];
    }

    /**
     * Ambil detail makanan dari food.get.v4, hasilkan nilai per 100g yang akurat.
     */
    public function getFood(string $foodId): array
    {
        return Cache::remember("fatsecret_food_{$foodId}", 3600, function () use ($foodId) {
            $res = Http::withToken($this->token())
                ->get("{$this->apiUrl}/food/v4", [
                    'food_id' => $foodId,
                    'format'  => 'json',
                ]);

            $food     = $res->json('food') ?? [];
            $servings = $food['servings']['serving'] ?? [];
            if (isset($servings['serving_id'])) $servings = [$servings];

            // Prioritas 1: sajian yang sudah 100g (metric_serving_amount=100, unit=g)
            $s = collect($servings)->first(
                fn($s) => (float)($s['metric_serving_amount'] ?? 0) === 100.0
                       && ($s['metric_serving_unit'] ?? '') === 'g'
            );

            // Prioritas 2: sajian gram lain → konversi ke 100g
            if (!$s) {
                $s = collect($servings)
                    ->filter(fn($s) => ($s['metric_serving_unit'] ?? '') === 'g'
                                    && (float)($s['metric_serving_amount'] ?? 0) > 0)
                    ->first();

                if ($s) {
                    $f = 100 / (float) $s['metric_serving_amount'];
                    $s = array_merge($s, [
                        'calories'     => round((float)($s['calories']     ?? 0) * $f, 1),
                        'fat'          => round((float)($s['fat']          ?? 0) * $f, 2),
                        'carbohydrate' => round((float)($s['carbohydrate'] ?? 0) * $f, 2),
                        'protein'      => round((float)($s['protein']      ?? 0) * $f, 2),
                    ]);
                }
            }

            // Last resort: sajian pertama apa adanya
            $s = $s ?? ($servings[0] ?? []);

            $kalori      = (float) ($s['calories']     ?? 0);
            $lemak       = (float) ($s['fat']          ?? 0);
            $karbohidrat = (float) ($s['carbohydrate'] ?? 0);
            $protein     = (float) ($s['protein']      ?? 0);

            $allServings = collect($servings)->map(fn($sv) => [
                'serving_description'   => $sv['serving_description'] ?? '',
                'metric_serving_amount' => isset($sv['metric_serving_amount']) ? (float) $sv['metric_serving_amount'] : null,
                'metric_serving_unit'   => $sv['metric_serving_unit'] ?? null,
                'kalori'                => round((float) ($sv['calories']     ?? 0), 1),
                'karbohidrat'           => round((float) ($sv['carbohydrate'] ?? 0), 2),
                'protein'               => round((float) ($sv['protein']      ?? 0), 2),
                'lemak'                 => round((float) ($sv['fat']          ?? 0), 2),
            ])->values()->all();

            return [
                'food_id'        => $food['food_id']   ?? $foodId,
                'nama_makanan'   => $food['food_name'] ?? '',
                'deskripsi'      => $food['food_name'] ?? '',
                'kalori'         => $kalori,
                'lemak'          => $lemak,
                'karbohidrat'    => $karbohidrat,
                'protein'        => $protein,
                'kelas_protein'  => $this->kelasProtein($protein),
                'kelas_karbo'    => $this->kelasKarbo($karbohidrat),
                'kelas_lemak'    => $this->kelasLemak($lemak),
                'servings'       => $allServings,
            ];
        });
    }

    private function parse(array $food): array
    {
        $desc = $food['food_description'] ?? '';

        preg_match('/Calories:\s*([\d.]+)/i', $desc, $cal);
        preg_match('/Fat:\s*([\d.]+)/i',      $desc, $fat);
        preg_match('/Carbs:\s*([\d.]+)/i',    $desc, $carbs);
        preg_match('/Protein:\s*([\d.]+)/i',  $desc, $protein);

        $kalori      = (float) ($cal[1]     ?? 0);
        $lemak       = (float) ($fat[1]     ?? 0);
        $karbohidrat = (float) ($carbs[1]   ?? 0);
        $prot        = (float) ($protein[1] ?? 0);

        // Deteksi ukuran sajian dalam gram untuk konversi ke per 100g
        $servingGrams = null;
        if (preg_match('/\bPer\s+([\d.]+)\s*g\b/i', $desc, $m)) {
            $servingGrams = (float) $m[1];
        } elseif (preg_match('/\(([\d.]+)\s*g\)/i', $desc, $m)) {
            $servingGrams = (float) $m[1];
        }

        $isPer100g = false;
        if ($servingGrams > 0) {
            $f = 100 / $servingGrams;
            $kalori      = round($kalori      * $f, 1);
            $lemak       = round($lemak       * $f, 1);
            $karbohidrat = round($karbohidrat * $f, 1);
            $prot        = round($prot        * $f, 1);
            $isPer100g   = true;
        }

        // Cek apakah description sudah menyebut "Per 100g" secara eksplisit
        if (!$isPer100g && preg_match('/\bPer\s+100\s*g\b/i', $desc)) {
            $isPer100g = true;
        }

        return [
            'food_id'        => $food['food_id'],
            'nama_makanan'   => $food['food_name'],
            'deskripsi'      => $desc,
            'kalori'         => $kalori,
            'lemak'          => $lemak,
            'karbohidrat'    => $karbohidrat,
            'protein'        => $prot,
            'is_per_100g'    => $isPer100g,
            'kelas_protein'  => $this->kelasProtein($prot),
            'kelas_karbo'    => $this->kelasKarbo($karbohidrat),
            'kelas_lemak'    => $this->kelasLemak($lemak),
        ];
    }

    // ── Klasifikasi ─────────────────────────────────────────────────────────

    private function kelasProtein(float $g): array
    {
        $level = $g < 5 ? 'Rendah' : ($g <= 10 ? 'Sedang' : 'Tinggi');
        return ['label' => $level, 'class' => $this->levelClass($level)];
    }

    private function kelasKarbo(float $g): array
    {
        $level = $g < 10 ? 'Rendah' : ($g <= 25 ? 'Sedang' : 'Tinggi');
        return ['label' => $level, 'class' => $this->levelClass($level)];
    }

    private function kelasLemak(float $g): array
    {
        $level = $g < 3 ? 'Rendah' : ($g <= 10 ? 'Sedang' : 'Tinggi');
        return ['label' => $level, 'class' => $this->levelClass($level)];
    }

    private function levelClass(string $level): string
    {
        return match($level) {
            'Rendah' => 'bg-emerald-50 text-emerald-600',
            'Sedang' => 'bg-amber-50 text-amber-600',
            'Tinggi' => 'bg-red-50 text-red-600',
            default  => 'bg-gray-50 text-gray-400',
        };
    }
}
