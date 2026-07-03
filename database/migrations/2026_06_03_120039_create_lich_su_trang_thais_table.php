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
        Schema::create('LichSuTrangThai', function (Blueprint $table) {

            $table->string('MaYeuCau', 10);

            //thêm title 
            $table->string('Title', 100);

            $table->string('TrangThai', 100);

            $table->dateTime('NgayCapNhat');

            $table->primary([
                'MaYeuCau',
                'TrangThai'
            ]);

            $table->foreign('MaYeuCau')
                ->references('MaYeuCau')
                ->on('YeuCau');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_su_trang_thais');
    }
};
