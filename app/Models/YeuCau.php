<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class YeuCau extends Model
{
    protected $table = 'YeuCau';
    protected $primaryKey = 'MaYeuCau';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaYeuCau',
        'NoiDung',
        'MaLoai',
        'file_dinh_kem',
        'MaNV',
        'MSSV'
    ];

    public function loaiYeuCau()
    {
        return $this->belongsTo(LoaiYeuCau::class, 'MaLoai');
    }

    public function nhanVien()
    {
        return $this->belongsTo(NhanVienTruong::class, 'MaNV');
    }

    public function sinhVien()
    {
        return $this->belongsTo(SinhVien::class, 'MSSV');
    }

    public function lichSuTrangThais()
    {
        return $this->hasMany(LichSuTrangThai::class, 'MaYeuCau');
    }

    
}
