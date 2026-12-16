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
    Schema::create('pengembalians', function (Blueprint $table) {
    $table->id('id_pengembalian');

    $table->foreignId('id_peminjaman')
        ->unique()
        ->constrained('peminjamans', 'id_peminjaman')
        ->restrictOnDelete()
        ->cascadeOnUpdate();

    $table->foreignId('id_admin')
        ->constrained('users')
        ->restrictOnDelete()
        ->cascadeOnUpdate();

    $table->date('tanggal_kembali');
    $table->decimal('denda', 12, 2)->default(0);
    $table->string('status', 30);

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
