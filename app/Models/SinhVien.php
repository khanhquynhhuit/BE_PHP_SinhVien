<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SinhVien extends Authenticatable
{
    protected $table = 'SinhVien';
    
    public function getAuthPasswordName()
    {
        return 'Password';
    }
    protected $primaryKey = 'MSSV';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MSSV',
        'HoTen',
        'Avatar',
        'NgaySinh',
        'GioiTinh',
        'SDT',
        'Email',
        'Password',
        'DiaChi',
        'MaLopHC'
    ];

    public function lopHanhChinh()
    {
        return $this->belongsTo(LopHanhChinh::class, 'MaLopHC');
    }



    public function yeuCaus()
    {
        return $this->hasMany(YeuCau::class, 'MSSV');
    }
    
}
