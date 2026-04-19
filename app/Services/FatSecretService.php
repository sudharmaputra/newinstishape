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

    private function parse(array $food): array
    {
        $desc = $food['food_description'] ?? '';

        preg_match('/Calories:\s*([\d.]+)/i',  $desc, $cal);
        preg_match('/Fat:\s*([\d.]+)/i',        $desc, $fat);
        preg_match('/Carbs:\s*([\d.]+)/i',      $desc, $carbs);
        preg_match('/Protein:\s*([\d.]+)/i',    $desc, $protein);

        return [
            'food_id'      => $food['food_id'],
            'nama_makanan' => $food['food_name'],
            'deskripsi'    => $desc,
            'kalori'       => (float) ($cal[1]     ?? 0),
            'lemak'        => (float) ($fat[1]     ?? 0),
            'karbohidrat'  => (float) ($carbs[1]   ?? 0),
            'protein'      => (float) ($protein[1] ?? 0),
        ];
    }
}
