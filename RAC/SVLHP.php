<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SVLHP extends Model
{
    protected $table = 'SV_LHP';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'MSSV',
        'MaLopHP'
    ];
    
}
