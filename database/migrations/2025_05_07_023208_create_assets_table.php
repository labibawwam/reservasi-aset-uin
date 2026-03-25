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
    Schema::create('assets', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();
        $table->string('nama');
        $table->enum('jenis', ['fasilitas', 'ruangan', 'laboratorium']);
        $table->enum('status', ['tersedia', 'dipinjam', 'rusak'])->default('tersedia');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('assets');
}

};
