<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phim extends Model
{
    protected $table = 'phim';
    protected $primaryKey = 'PhimID';
    public $timestamps = false;

    protected $fillable = [
        'MaPhim',
        'TenPhim',
        'MoTa',
        'NgayKhoiChieu',
        'ThoiLuong',
        'DaoDien',
        'PhanLoaiDoTuoi',
        'Poster',
        'TrangThai',
        'MaTheLoai'
    ];

    public function theLoai()
    {
        return $this->belongsTo(TheLoai::class, 'MaTheLoai', 'MaTheLoai');
    }

    public function lichChieus()
    {
        return $this->hasMany(LichChieu::class, 'PhimID', 'PhimID');
    }

    public function getPosterUrlAttribute()
    {
        if (empty($this->Poster)) {
            return asset('anhphim/001.png');
        }
        if (file_exists(public_path('anhphim/' . $this->Poster))) {
            return asset('anhphim/' . $this->Poster);
        }
        if (file_exists(public_path('Content/HinhAnhSP/' . $this->Poster))) {
            return asset('Content/HinhAnhSP/' . $this->Poster);
        }
        return asset('anhphim/' . $this->Poster);
    }
}
