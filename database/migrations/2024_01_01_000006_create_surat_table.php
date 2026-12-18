<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->string('perihal');
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->date('tanggal_surat');
            $table->string('pengirim')->nullable();  // untuk surat masuk
            $table->string('tujuan')->nullable();     // untuk surat keluar
            $table->string('berkas')->nullable();     // path PDF
            $table->text('keterangan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
