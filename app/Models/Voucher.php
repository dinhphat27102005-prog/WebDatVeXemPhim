<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';
    protected $primaryKey = 'VoucherID';
    public $timestamps = false;

    protected $fillable = [
        'Code',
        'DiscountAmount',
        'Description',
        'ExpiryDate',
        'IsActive'
    ];

    protected $casts = [
        'ExpiryDate' => 'datetime',
        'DiscountAmount' => 'decimal:2',
        'IsActive' => 'boolean'
    ];
}
