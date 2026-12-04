<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhomNguoiDung extends Model
{
    protected $table = 'nhomnguoidung';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Name'
    ];

    public function nguoiDungs()
    {
        return $this->hasMany(NguoiDung::class, 'GroupID', 'ID');
    }
}
