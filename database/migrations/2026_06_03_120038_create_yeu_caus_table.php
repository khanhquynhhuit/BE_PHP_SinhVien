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
        Schema::create('YeuCau', function (Blueprint $table) {

            $table->string('MaYeuCau', 10)->primary();

            $table->text('NoiDung')->nullable();

            $table->string('MaLoai', 10);

            $table->string('file_dinh_kem')->nullable();

            $table->string('MaNV', 10)->nullable();

            $table->string('MSSV', 10);

            $table->foreign('MaLoai')
                ->references('MaLoai')
                ->on('LoaiYeuCau');

            $table->foreign('MaNV')
                ->references('MaNV')
                ->on('NhanVienTruong');

            $table->foreign('MSSV')
                ->references('MSSV')
                ->on('SinhVien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yeu_caus');
    }
};
