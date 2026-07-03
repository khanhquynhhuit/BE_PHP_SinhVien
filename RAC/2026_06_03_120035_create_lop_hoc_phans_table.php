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
        Schema::create('LopHocPhan', function (Blueprint $table) {

            $table->string('MaLopHP', 10)->primary();

            $table->string('TenLopHP', 100);

            $table->string('MaMon', 10);

            $table->string('MaNV', 10);

            $table->string('HocKy', 10)->nullable();

            $table->string('NamHoc', 20)->nullable();

            $table->foreign('MaMon')
                ->references('MaMon')
                ->on('MonHoc');

            $table->foreign('MaNV')
                ->references('MaNV')
                ->on('NhanVienTruong');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lop_hoc_phans');
    }
};
