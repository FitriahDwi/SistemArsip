<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archives', function (Blueprint $table) {
            $table->id();

            $table->string('judul_berkas');
            $table->string('nomor_berkas')->nullable();
            $table->string('jenis_berkas');
            $table->date('tanggal_berkas')->nullable();

            $table->string('file_path');

            $table->enum('status', [
                'dikirim',
                'diproses',
                'diterima',
                'ditolak'
            ])->default('dikirim');

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
