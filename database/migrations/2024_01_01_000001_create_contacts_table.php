<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp');
            $table->string('nomor_rm')->nullable()->comment('Nomor Rekam Medis');
            $table->string('alamat')->nullable();
            $table->string('poli')->nullable();
            $table->string('dokter')->nullable();
            $table->date('tanggal_kunjungan')->nullable();
            $table->string('jam_kunjungan')->nullable();
            $table->string('diagnosa')->nullable();
            $table->string('grup')->nullable()->comment('Grup / Kategori kontak');
            $table->json('custom_fields')->nullable()->comment('Field tambahan bebas');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('no_hp');
            $table->index('grup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
