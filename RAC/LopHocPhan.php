<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LopHocPhan extends Model
{
    protected $table = 'LopHocPhan';
    protected $primaryKey = 'MaLopHP';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaLopHP',
        'TenLopHP',
        'MaMon',
        'MaNV',
        'HocKy',
        'NamHoc'
    ];

    public function monHoc()
    {
        return $this->belongsTo(MonHoc::class, 'MaMon');
    }

    public function giangVien()
    {
        return $this->belongsTo(NhanVienTruong::class, 'MaNV');
    }

    public function sinhViens()
    {
        return $this->belongsToMany(
            SinhVien::class,
            'SV_LHP',
            'MaLopHP',
            'MSSV'
        );
    }
    
}
