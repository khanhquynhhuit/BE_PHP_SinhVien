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
        Schema::create('SV_LHP', function (Blueprint $table) {

            $table->string('MSSV', 10);

            $table->string('MaLopHP', 10);

            $table->primary([
                'MSSV',
                'MaLopHP'
            ]);

            $table->foreign('MSSV')
                ->references('MSSV')
                ->on('SinhVien');

            $table->foreign('MaLopHP')
                ->references('MaLopHP')
                ->on('LopHocPhan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('s_v_l_h_p_s');
    }
};
