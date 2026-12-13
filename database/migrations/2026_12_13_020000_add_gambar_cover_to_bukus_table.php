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
        // Tabel "gambar_cover" berasal dari migration lama yang salah (membuat tabel, bukan kolom).
        Schema::dropIfExists('gambar_cover');

        if (! Schema::hasColumn('bukus', 'gambar_cover')) {
            Schema::table('bukus', function (Blueprint $table) {
                $table->string('gambar_cover')->nullable()->after('deskripsi');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('bukus', 'gambar_cover')) {
            Schema::table('bukus', function (Blueprint $table) {
                $table->dropColumn('gambar_cover');
            });
        }
    }
};
