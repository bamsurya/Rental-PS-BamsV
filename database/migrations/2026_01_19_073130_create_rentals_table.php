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
        Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('playstation_id')->constrained()->cascadeOnDelete();
    $table->string('nama_penyewa');
    $table->date('tanggal_sewa');
    $table->date('tanggal_kembali');
    $table->integer('lama_sewa');
    $table->integer('total_harga');
    $table->enum('status', ['disewa','kembali'])->default('disewa');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
