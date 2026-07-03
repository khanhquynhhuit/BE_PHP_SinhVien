<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LoaiYeuCau extends Model
{
    protected $table = 'LoaiYeuCau';
    protected $primaryKey = 'MaLoai';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaLoai',
        'TenLoai',
        'MaPhong',
        'BieuMau'
    ];

    public function phongBan()
    {
        return $this->belongsTo(PhongBan::class, 'MaPhong');
    }

    public function yeuCaus()
    {
        return $this->hasMany(YeuCau::class, 'MaLoai');
    }

    
}
