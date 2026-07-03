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
        Schema::create('Nganh', function (Blueprint $table) {
            $table->string('MaNganh', 10)->primary();
            $table->string('TenNganh', 100);
            $table->string('MaKhoa', 10)->nullable();
            
            $table->foreign('MaKhoa')->references('MaKhoa')->on('Khoa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nganhs');
    }
};
