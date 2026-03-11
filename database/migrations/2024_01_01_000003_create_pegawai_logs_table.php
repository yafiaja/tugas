<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id');
            $table->string('aksi', 50)->comment('edit, hapus, hide, restore');
            $table->json('data_lama')->nullable()->comment('Data sebelum diubah');
            $table->json('data_baru')->nullable()->comment('Data setelah diubah');
            $table->unsignedBigInteger('user_id')->nullable()->comment('User yang melakukan aksi');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->foreign('pegawai_id')->references('id')->on('pegawai')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['pegawai_id', 'aksi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai_logs');
    }
};