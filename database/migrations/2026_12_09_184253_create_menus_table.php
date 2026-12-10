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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu', 120);
            $table->string('kategori', 50);
            $table->unsignedInteger('harga');
            $table->unsignedInteger('harga_varian')->nullable();
            $table->string('keterangan_varian', 80)->nullable();
            $table->boolean('is_favorit')->default(false);
            $table->boolean('is_baru')->default(false);
            $table->boolean('is_tersedia')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
