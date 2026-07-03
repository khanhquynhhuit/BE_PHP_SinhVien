<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThongBao extends Model
{
    protected $table = 'ThongBao';
    protected $primaryKey = 'MaTB';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // We use NgayDang explicitly

    protected $fillable = [
        'MaTB',
        'TieuDe',
        'NoiDung',
        'NgayDang',
        'LoaiTB',
        'MaNV', // Người đăng
        'MSSV', // Dành cho thông báo cá nhân
    ];

    public function nhanVien()
    {
        return $this->belongsTo(NhanVienTruong::class, 'MaNV');
    }
}
