<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LopHanhChinh extends Model
{
    protected $table = 'LopHanhChinh';
    protected $primaryKey = 'MaLopHC';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaLopHC',
        'TenLopHC',
        'SiSo',
        'MaCoVan',
        'MaNganh'
    ];

    public function nganh()
    {
        return $this->belongsTo(Nganh::class, 'MaNganh');
    }

    public function coVan()
    {
        return $this->belongsTo(NhanVienTruong::class, 'MaCoVan');
    }

    public function sinhViens()
    {
        return $this->hasMany(SinhVien::class, 'MaLopHC');
    }

   
}
