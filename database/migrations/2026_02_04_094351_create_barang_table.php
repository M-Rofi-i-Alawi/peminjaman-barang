<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('stok')->default(0);
            $table->foreignId('id_kategori')->constrained('kategori')->onDelete('cascade');
            $table->string('kondisi')->default('baik');
            $table->timestamps();
        });
        
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};