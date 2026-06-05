<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $normal = DB::table('kategori')->where('kategori_bmi', 'Normal')->value('id');
        $kurus  = DB::table('kategori')->where('kategori_bmi', 'Kurus')->value('id');
        $gemuk  = DB::table('kategori')->where('kategori_bmi', 'Gemuk')->value('id');

        if ($normal && $kurus) {
            // BMI 18–18.49 sebelumnya Kurus, sekarang Normal
            DB::table('ukur')
                ->where('kategori_id', $kurus)
                ->whereBetween('bmi', [18, 18.49])
                ->update(['kategori_id' => $normal]);
        }

        if ($normal && $gemuk) {
            // BMI tepat 25 sebelumnya Gemuk, sekarang Normal
            DB::table('ukur')
                ->where('kategori_id', $gemuk)
                ->where('bmi', 25)
                ->update(['kategori_id' => $normal]);
        }
    }

    public function down(): void
    {
        //
    }
};
