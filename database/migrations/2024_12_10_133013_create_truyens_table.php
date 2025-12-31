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
        Schema::create('truyens', function (Blueprint $table) {
            $table->id();
            $table->integer('id_the_loai');
            $table->string('ten_truyen');
            $table->string('slug_truyen');
            $table->string('hinh_anh');
            $table->string('tac_gia');
            $table->string('mo_ta');
            $table->string('nam_phat_hanh');
            $table->integer('tinh_trang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('truyens');
    }
};
