<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RapChieu extends Model
{
    protected $table = 'rap_chieu';
    protected $primaryKey = 'RapID';
    public $timestamps = false;

    protected $fillable = [
        'MaRap',
        'TenRap',
        'DiaChi',
        'ThanhPho',
        'SoDienThoai'
    ];

    public function phongChieus()
    {
        return $this->hasMany(PhongChieu::class, 'RapID', 'RapID');
    }
}
