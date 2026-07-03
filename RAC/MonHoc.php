<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MonHoc extends Model
{
    protected $table = 'MonHoc';
    protected $primaryKey = 'MaMon';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaMon',
        'TenMon',
        'SoTinChi',
        'SoTiet',
        'MaNganh'
    ];

    public function nganh()
    {
        return $this->belongsTo(Nganh::class, 'MaNganh');
    }

    public function lopHocPhans()
    {
        return $this->hasMany(LopHocPhan::class, 'MaMon');
    }
    
}
