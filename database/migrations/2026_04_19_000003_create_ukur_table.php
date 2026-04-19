<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukur', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_ukur');
            $table->decimal('tinggi', 5, 2);
            $table->decimal('berat', 5, 2);
            $table->integer('tensi_kon');
            $table->integer('tensi_rel');
            $table->decimal('bmi', 5, 2);
            $table->foreignId('kategori_id')->constrained('kategori')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukur');
    }
};
