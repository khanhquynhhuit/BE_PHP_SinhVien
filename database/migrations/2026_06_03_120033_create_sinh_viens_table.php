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
        Schema::create('SinhVien', function (Blueprint $table) {

            $table->string('MSSV', 10)->primary();

            $table->string('HoTen', 100);

            //thêm hình ảnh cho sinh viên.
            $table->string('Avatar', 255)-> nullable();

            $table->dateTime('NgaySinh')->nullable();

            $table->string('GioiTinh', 10)->nullable();

            $table->string('SDT', 20)->nullable();

            $table->string('Email', 100)->nullable();

            $table->string('Password');

            $table->string('DiaChi', 200)->nullable();

            $table->string('MaLopHC', 10);

            $table->foreign('MaLopHC')
                ->references('MaLopHC')
                ->on('LopHanhChinh');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinh_viens');
    }
};
