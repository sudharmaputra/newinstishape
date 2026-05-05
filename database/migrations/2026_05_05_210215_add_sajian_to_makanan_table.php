<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('makanan', function (Blueprint $table) {
            $table->string('sajian')->nullable()->after('nama_makanan');
        });
    }

    public function down(): void
    {
        Schema::table('makanan', function (Blueprint $table) {
            $table->dropColumn('sajian');
        });
    }
};
