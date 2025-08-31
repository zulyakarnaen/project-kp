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
    Schema::create('menu_harians', function (Blueprint $table) {
        $table->id();
        $table->string('hari');
        $table->date('tanggal');
        $table->string('menu');
        $table->text('informasi_gizi');
        $table->text('deskripsi_resep');
        $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_harians');
    }
};
