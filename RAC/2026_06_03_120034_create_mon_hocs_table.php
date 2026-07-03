<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /// bỏ 
    public function up(): void
    {
        Schema::create('MonHoc', function (Blueprint $table) {

            $table->string('MaMon', 10)->primary();

            $table->string('TenMon', 100);

            $table->integer('SoTinChi')->nullable();

            $table->integer('SoTiet');

            $table->string('MaNganh', 10);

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
        Schema::dropIfExists('mon_hocs');
    }
};
