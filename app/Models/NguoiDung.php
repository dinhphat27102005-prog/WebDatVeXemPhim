<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NguoiDung extends Model
{
    protected $table = 'nguoidung';
    protected $primaryKey = 'UserID';
    public $timestamps = false;

    protected $fillable = [
        'UserName',
        'Password',
        'GroupID',
        'Name'
    ];

    public function nhom()
    {
        return $this->belongsTo(NhomNguoiDung::class, 'GroupID', 'ID');
    }

    public function khachHang()
    {
        return $this->hasOne(KhachHang::class, 'UserID', 'UserID');
    }
}
