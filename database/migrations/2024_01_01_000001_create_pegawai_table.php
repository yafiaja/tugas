<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->unique()->comment('Nomor Induk Pegawai');
            $table->string('nama', 100);
            $table->string('jabatan', 100)->nullable();
            $table->enum('status', ['Aktif', 'Pensiun', 'Pindah'])->default('Aktif');
            $table->boolean('is_hidden')->default(false)->comment('Data disembunyikan dari tampilan');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};  