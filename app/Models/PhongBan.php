<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PhongBan extends Model
{
    protected $table = 'PhongBan';
    protected $primaryKey = 'MaPhong';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaPhong',
        'TenPhong'
    ];

    public function nhanVienTruongs()
    {
        return $this->hasMany(NhanVienTruong::class, 'MaPhong');
    }

    public function loaiYeuCaus()
    {
        return $this->hasMany(LoaiYeuCau::class, 'MaPhong');
    }
    
}
