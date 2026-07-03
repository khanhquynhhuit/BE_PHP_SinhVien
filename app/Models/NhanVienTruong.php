<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NhanVienTruong extends Authenticatable
{
    protected $table = 'NhanVienTruong';
    
    public function getAuthPasswordName()
    {
        return 'Password';
    }
    protected $primaryKey = 'MaNV';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaNV',
        'HoTen',
        'Avatar',
        'Email',
        'SDT',
        'NgaySinh',
        'GioiTinh',
        'Password',
        'Role',
        'MaKhoa',
        'MaPhong'
    ];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'MaKhoa');
    }

    public function phongBan()
    {
        return $this->belongsTo(PhongBan::class, 'MaPhong');
    }



    public function yeuCaus()
    {
        return $this->hasMany(YeuCau::class, 'MaNV');
    }

    protected $hidden = [
        'Password'
    ];
   
}
