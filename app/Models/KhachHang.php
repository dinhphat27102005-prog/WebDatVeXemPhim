<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhachHang extends Model
{
    protected $table = 'khach_hang';
    protected $primaryKey = 'KhachHangID';
    public $timestamps = false;

    protected $fillable = [
        'MaKhachHang',
        'Ngaysinh',
        'TenDayDu',
        'Email',
        'SoDienThoai',
        'DiemThanhVien',
        'UserID',
        'NgayTaoTaiKhoan'
    ];

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'UserID', 'UserID');
    }

    public function donDatVes()
    {
        return $this->hasMany(DonDatVe::class, 'KhachHangID', 'KhachHangID');
    }

    public function getMaKhachHangAttribute($val)
    {
        if ($val) return $val;
        return 'KH' . str_pad($this->KhachHangID, 8, '0', STR_PAD_LEFT);
    }
}
