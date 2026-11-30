<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();                            // id auto increment
            $table->string('full_name');             // nama lengkap
            $table->string('headline');              // jabatan/role
            $table->text('bio');                     // bio panjang
            $table->string('photo')->nullable();     // nama file foto
            $table->string('cv_file')->nullable();   // nama file CV
            $table->string('github')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('email')->nullable();
            $table->string('instagram')->nullable();
            $table->timestamps();                    // created_at, updated_at
        });
    }
    public function down(): void {
        Schema::dropIfExists('profiles');
    }
};