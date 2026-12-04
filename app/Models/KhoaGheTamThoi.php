<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhoaGheTamThoi extends Model
{
    protected $table = 'khoa_ghe_tam_thoi';
    protected $primaryKey = 'KhoaGheID';
    public $timestamps = false;

    protected $fillable = [
        'MaKhoa',
        'LichChieuID',
        'GheID',
        'KhachHangID',
        'ThoiGianKhoa',
        'ThoiGianHetHan'
    ];

    protected $casts = [
        'ThoiGianKhoa' => 'datetime',
        'ThoiGianHetHan' => 'datetime'
    ];

    public function lichChieu()
    {
        return $this->belongsTo(LichChieu::class, 'LichChieuID', 'LichChieuID');
    }

    public function gheNgoi()
    {
        return $this->belongsTo(GheNgoi::class, 'GheID', 'GheID');
    }

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }
}
