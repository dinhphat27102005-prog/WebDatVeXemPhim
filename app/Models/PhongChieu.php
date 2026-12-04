<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhongChieu extends Model
{
    protected $table = 'phong_chieu';
    protected $primaryKey = 'PhongID';
    public $timestamps = false;

    protected $fillable = [
        'MaPhong',
        'RapID',
        'TenPhong'
    ];

    public function rapChieu()
    {
        return $this->belongsTo(RapChieu::class, 'RapID', 'RapID');
    }

    public function gheNgois()
    {
        return $this->hasMany(GheNgoi::class, 'PhongID', 'PhongID');
    }

    public function lichChieus()
    {
        return $this->hasMany(LichChieu::class, 'PhongID', 'PhongID');
    }
}
