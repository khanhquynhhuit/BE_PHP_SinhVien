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
        Schema::create('LoaiYeuCau', function (Blueprint $table) {

            $table->string('MaLoai', 10)->primary();

            $table->string('TenLoai', 100);

            $table->string('MaPhong', 10);

            $table->string('BieuMau', 255)->nullable();

            $table->foreign('MaPhong')
                ->references('MaPhong')
                ->on('PhongBan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loai_yeu_caus');
    }
};
