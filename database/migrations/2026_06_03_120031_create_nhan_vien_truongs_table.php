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
        Schema::create('NhanVienTruong', function (Blueprint $table) {

            $table->string('MaNV', 10)->primary();
            //Thêm cột hình ảnh cho nhan viên
            $table->string('Avatar', 255)->nullable();

            $table->string('HoTen', 100);
            $table->string('Email', 100)->nullable();
            $table->string('SDT', 20)->nullable();

            $table->dateTime('NgaySinh')->nullable();

            $table->string('GioiTinh', 10)->nullable();

            $table->string('Password');
            $table->string('Role')->nullable();

            $table->string('MaKhoa', 10)->nullable();
            $table->string('MaPhong', 10)->nullable();

            $table->foreign('MaKhoa')
                ->references('MaKhoa')
                ->on('Khoa');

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
        Schema::dropIfExists('nhan_vien_truongs');
    }
};
