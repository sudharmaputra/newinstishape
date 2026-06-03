<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Ukur;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UkurController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id'        => ['required', 'string', 'exists:users,id_pengguna'],
            'berat'     => ['required', 'numeric', 'min:1', 'max:300'],
            'tinggi'    => ['required', 'numeric', 'min:50', 'max:250'],
            'sistolik'  => ['required', 'integer', 'min:50', 'max:250'],
            'diastolik' => ['required', 'integer', 'min:30', 'max:150'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data tidak valid',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pengguna = User::where('id_pengguna', $request->id)->firstOrFail();

        $tinggiMeter = $request->tinggi / 100;
        $bmi = round($request->berat / ($tinggiMeter ** 2), 2);

        $kategori = $this->getKategori($bmi);

        $ukur = Ukur::create([
            'user_id'     => $pengguna->id,
            'tgl_ukur'    => now()->toDateString(),
            'berat'       => $request->berat,
            'tinggi'      => $request->tinggi,
            'tensi_kon'   => $request->sistolik,
            'tensi_rel'   => $request->diastolik,
            'bmi'         => $bmi,
            'kategori_id' => $kategori->id,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data pengukuran berhasil disimpan',
            'data'    => [
                'id_ukur'    => $ukur->id,
                'pengguna'   => $pengguna->name,
                'tgl_ukur'   => $ukur->tgl_ukur,
                'berat'      => $ukur->berat,
                'tinggi'     => $ukur->tinggi,
                'bmi'        => $ukur->bmi,
                'kategori'   => $kategori->kategori_bmi,
                'tensi'      => "{$ukur->tensi_kon}/{$ukur->tensi_rel} mmHg",
            ],
        ], 201);
    }

    private function getKategori(float $bmi): Kategori
    {
        return match (true) {
            $bmi < 18.5 => Kategori::where('kategori_bmi', 'Kurus')->firstOrFail(),
            $bmi < 25   => Kategori::where('kategori_bmi', 'Normal')->firstOrFail(),
            $bmi < 30   => Kategori::where('kategori_bmi', 'Gemuk')->firstOrFail(),
            default     => Kategori::where('kategori_bmi', 'Obesitas')->firstOrFail(),
        };
    }
}
