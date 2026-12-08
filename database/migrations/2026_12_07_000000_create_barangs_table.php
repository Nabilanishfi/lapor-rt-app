<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama', 120);
            $table->string('lokasi', 120)->index();
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('satuan', 30)->default('Unit');
            $table->string('kondisi', 20)->index();
            $table->string('catatan', 500)->nullable();
            $table->string('foto');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('riwayat_kondisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained()->cascadeOnDelete();
            $table->string('kondisi_lama', 20)->nullable();
            $table->string('kondisi_baru', 20);
            $table->string('keterangan', 500)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kondisis');
        Schema::dropIfExists('barangs');
    }
};
