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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('nomor_tiket')->unique();
            $table->string('nama');
            $table->string('unit');
            $table->enum('tipe', ['incident', 'request'])->default('incident');
            $table->string('jenis');
            $table->string('ruang');
            $table->text('detail');
            $table->string('bukti')->nullable();
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }
};
