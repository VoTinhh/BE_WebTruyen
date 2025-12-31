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
        Schema::create('chi_tiet_chuongs', function (Blueprint $table) {
            $table->id();
            $table->integer('id_chuong');
            $table->string('link_hinh_anh');
            $table->integer('thu_tu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_chuongs');
    }
};
