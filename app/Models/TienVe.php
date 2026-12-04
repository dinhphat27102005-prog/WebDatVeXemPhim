<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TienVe extends Model
{
    protected $table = 'tienve';
    protected $primaryKey = 'LoaiGhe';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'LoaiGhe',
        'GiaTien'
    ];
}
