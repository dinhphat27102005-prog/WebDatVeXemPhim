<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GheNgoi extends Model
{
    protected $table = 'ghe_ngoi';
    protected $primaryKey = 'GheID';
    public $timestamps = false;

    protected $fillable = [
        'PhongID',
        'HangGhe',
        'SoGhe',
        'LoaiGhe'
    ];

    public function phongChieu()
    {
        return $this->belongsTo(PhongChieu::class, 'PhongID', 'PhongID');
    }

    public function chiTietVes()
    {
        return $this->hasMany(ChiTietVe::class, 'GheID', 'GheID');
    }
}
