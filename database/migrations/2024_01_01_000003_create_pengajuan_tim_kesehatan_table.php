<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_tim_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan')->unique();
            $table->string('nama_acara');
            $table->string('nama_pemohon');
            $table->string('instansi_pemohon')->nullable();
            $table->string('no_hp_pemohon');
            $table->date('tanggal_acara');
            $table->string('lokasi_acara');
            $table->integer('estimasi_peserta')->nullable();
            $table->integer('jumlah_personil_dibutuhkan')->nullable();
            $table->text('keterangan_tambahan')->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'disetujui', 'ditolak'])->default('menunggu_verifikasi');
            $table->text('catatan_komandan')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_tim_kesehatan');
    }
};
