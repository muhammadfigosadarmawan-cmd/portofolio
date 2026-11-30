<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom `year` pada certificates dibuat boleh kosong supaya sertifikat placeholder
 * tidak perlu diberi tahun karangan. Isi tahun yang benar saat data asli tersedia.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->year('year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->year('year')->nullable(false)->change();
        });
    }
};
