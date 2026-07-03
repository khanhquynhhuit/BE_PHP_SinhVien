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
        Schema::create('LopHanhChinh', function (Blueprint $table) {

            $table->string('MaLopHC', 10)->primary();

            $table->string('TenLopHC', 100);

            $table->integer('SiSo')->nullable();

            $table->string('MaCoVan', 10)->nullable();

            $table->string('MaNganh', 10);

            $table->foreign('MaCoVan')
                ->references('MaNV')
                ->on('NhanVienTruong');

            $table->foreign('MaNganh')
                ->references('MaNganh')
                ->on('Nganh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lop_hanh_chinhs');
    }
};
