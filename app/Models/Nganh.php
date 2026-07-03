<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Nganh extends Model
{
     protected $table = 'Nganh';
    protected $primaryKey = 'MaNganh';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'MaNganh',
        'TenNganh',
        'MaKhoa'
    ];

    public function khoa()
    {
        return $this->belongsTo(Khoa::class, 'MaKhoa');
    }

    public function lopHanhChinhs()
    {
        return $this->hasMany(LopHanhChinh::class, 'MaNganh');
    }



    
}
