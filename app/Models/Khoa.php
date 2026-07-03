<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Khoa extends Model
{
    protected $table = 'Khoa';
    protected $primaryKey = 'MaKhoa';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaKhoa',
        'TenKhoa'
    ];

    public function nhanVienTruongs()
    {
        return $this->hasMany(NhanVienTruong::class, 'MaKhoa');
    }

    
}
