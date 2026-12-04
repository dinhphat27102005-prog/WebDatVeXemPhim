<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonDatVe extends Model
{
    protected $table = 'don_dat_ve';
    protected $primaryKey = 'DonDatVeID';
    public $timestamps = false;

    protected $fillable = [
        'MaDatVe',
        'KhachHangID',
        'TongTienDonHang',
        'TrangThaiDonHang',
        'ThoiGianDat'
    ];

    protected $casts = [
        'ThoiGianDat' => 'datetime',
        'TongTienDonHang' => 'decimal:2'
    ];

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }

    public function chiTietVes()
    {
        return $this->hasMany(ChiTietVe::class, 'DonDatVeID', 'DonDatVeID');
    }

    public function getMaDatVeAttribute($val)
    {
        if ($val) return $val;
        return 'DV' . str_pad($this->DonDatVeID, 8, '0', STR_PAD_LEFT);
    }
}
