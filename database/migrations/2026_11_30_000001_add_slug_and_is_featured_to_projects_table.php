<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Latihan 5a butuh `slug` (untuk GET /projects/{slug}) dan `is_featured`
 * (untuk filter ?featured=true). Tabel projects dari Latihan 4b belum punya keduanya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'slug')) {
                $table->string('slug', 170)->nullable()->unique()->after('title');
            }
            if (! Schema::hasColumn('projects', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('repo_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('projects', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
        });
    }
};
