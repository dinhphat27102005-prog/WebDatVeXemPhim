<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietVe extends Model
{
    protected $table = 'chi_tiet_ve';
    protected $primaryKey = 'ChiTietVeID';
    public $timestamps = false;

    protected $fillable = [
        'DonDatVeID',
        'LichChieuID',
        'GheID',
        'LoaiGhe',
        'LoaiVe',
        'TrangThaiSuDung'
    ];

    public function donDatVe()
    {
        return $this->belongsTo(DonDatVe::class, 'DonDatVeID', 'DonDatVeID');
    }

    public function lichChieu()
    {
        return $this->belongsTo(LichChieu::class, 'LichChieuID', 'LichChieuID');
    }

    public function gheNgoi()
    {
        return $this->belongsTo(GheNgoi::class, 'GheID', 'GheID');
    }

    public function tienVe()
    {
        return $this->belongsTo(TienVe::class, 'LoaiGhe', 'LoaiGhe');
    }
}
