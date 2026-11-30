<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                    // HTML5
            $table->enum('category', ['Frontend','Backend','Database','Tools']);
            $table->string('icon')->nullable();                        // nama file ikon
            $table->unsignedTinyInteger('level')->default(80);         // 0-100
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('skills');
    }
};