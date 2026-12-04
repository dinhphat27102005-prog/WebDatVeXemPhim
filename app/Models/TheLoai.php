<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TheLoai extends Model
{
    protected $table = 'theloai';
    protected $primaryKey = 'MaTheLoai';
    public $timestamps = false;

    protected $fillable = [
        'TenTheLoai'
    ];

    public function phims()
    {
        return $this->hasMany(Phim::class, 'MaTheLoai', 'MaTheLoai');
    }
}
