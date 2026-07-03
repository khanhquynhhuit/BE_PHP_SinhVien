<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LichSuTrangThai extends Model
{
    protected $table = 'LichSuTrangThai';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'MaYeuCau',
        'Title',
        'TrangThai',
        'NgayCapNhat'
    ];

    public function yeuCau()
    {
        return $this->belongsTo(YeuCau::class, 'MaYeuCau');
    }

    
}
