<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatan')->nullOnDelete();
            $table->string('judul');
            $table->enum('jenis', ['proposal', 'lpj', 'lainnya'])->default('lainnya');
            $table->string('berkas'); // path PDF
            $table->enum('status', ['menunggu', 'disetujui', 'revisi', 'ditolak'])->default('menunggu');
            $table->text('catatan_komandan')->nullable();
            $table->foreignId('divalidasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('divalidasi_at')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kegiatan');
    }
};
