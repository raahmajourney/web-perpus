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
    Schema::create('peminjamans', function (Blueprint $table) {
    $table->id('id_peminjaman');

    // Anggota yang meminjam
    $table->foreignId('id_anggota')
        ->constrained('users')
        ->restrictOnDelete()
        ->cascadeOnUpdate();

    // Admin yang melayani peminjaman
    $table->foreignId('id_admin')
        ->constrained('users')
        ->restrictOnDelete()
        ->cascadeOnUpdate();

    $table->date('tanggal_pinjam');
    $table->date('tanggal_jatuh_tempo');
    $table->string('status', 30);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
