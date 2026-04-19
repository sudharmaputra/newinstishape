<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('makanan', function (Blueprint $table) {
            $table->enum('waktu_makan', ['pagi', 'siang', 'malam', 'snack'])->default('siang')->after('karbohidrat');
        });
    }

    public function down(): void
    {
        Schema::table('makanan', function (Blueprint $table) {
            $table->dropColumn('waktu_makan');
        });
    }
};
