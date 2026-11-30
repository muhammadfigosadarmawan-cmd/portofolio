<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['education','work']);
            $table->string('title');
            $table->string('institution');
            $table->string('period');                     // "2022 - Sekarang"
            $table->text('description')->nullable();      // bullet, pakai newline
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('experiences');
    }
};