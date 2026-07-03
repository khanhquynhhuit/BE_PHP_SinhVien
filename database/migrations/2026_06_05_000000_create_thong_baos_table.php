<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ThongBao', function (Blueprint $table) {
            $table->string('MaTB', 20)->primary();
            $table->string('TieuDe', 255);
            $table->text('NoiDung');
            $table->dateTime('NgayDang')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('LoaiTB', 50)->default('Thông báo');
            $table->string('MaNV', 10)->nullable();

            $table->foreign('MaNV')->references('MaNV')->on('NhanVienTruong')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ThongBao');
    }
};
