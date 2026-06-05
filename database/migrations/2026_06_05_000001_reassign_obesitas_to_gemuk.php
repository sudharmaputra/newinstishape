<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $gemuk    = DB::table('kategori')->where('kategori_bmi', 'Gemuk')->value('id');
        $obesitas = DB::table('kategori')->where('kategori_bmi', 'Obesitas')->value('id');

        if ($gemuk && $obesitas) {
            DB::table('ukur')->where('kategori_id', $obesitas)->update(['kategori_id' => $gemuk]);
        }
    }

    public function down(): void
    {
        // tidak di-revert karena nilai BMI asli bisa dihitung ulang jika diperlukan
    }
};
