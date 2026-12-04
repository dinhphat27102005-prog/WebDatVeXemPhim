<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichChieu extends Model
{
    protected $table = 'lich_chieu';
    protected $primaryKey = 'LichChieuID';
    public $timestamps = false;

    protected $fillable = [
        'MaLichChieu',
        'PhimID',
        'PhongID',
        'ThoiGianBatDau',
        'DinhDang',
        'TrangThai'
    ];

    protected $casts = [
        'ThoiGianBatDau' => 'datetime'
    ];

    public function phim()
    {
        return $this->belongsTo(Phim::class, 'PhimID', 'PhimID');
    }

    public function phongChieu()
    {
        return $this->belongsTo(PhongChieu::class, 'PhongID', 'PhongID');
    }

    public function chiTietVes()
    {
        return $this->hasMany(ChiTietVe::class, 'LichChieuID', 'LichChieuID');
    }

    public function khoaGhes()
    {
        return $this->hasMany(KhoaGheTamThoi::class, 'LichChieuID', 'LichChieuID');
    }
}
