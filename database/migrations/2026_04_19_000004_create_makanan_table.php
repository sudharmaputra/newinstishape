<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('makanan', function (Blueprint $table) {
            $table->id();
            $table->string('gambar_mk')->nullable();
            $table->string('nama_makanan');
            $table->text('deskripsi')->nullable();
            $table->integer('energi');
            $table->integer('kalori');
            $table->decimal('lemak', 8, 2);
            $table->decimal('protein', 8, 2);
            $table->decimal('karbohidrat', 8, 2);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makanan');
    }
};
