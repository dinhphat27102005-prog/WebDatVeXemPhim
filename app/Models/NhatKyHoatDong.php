<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhatKyHoatDong extends Model
{
    protected $table = 'nhatkyhoatdong';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Username',
        'HanhDong',
        'KetQua',
        'ChiTiet',
        'ControllerName',
        'ActionName',
        'RequestMethod',
        'Browser',
        'Device',
        'HeDieuHanh',
        'IpAddress',
        'ThoiGian'
    ];

    public static function ghiLog($action, $detail = '', $result = 'SUCCESS', $controller = '', $actionName = '')
    {
        try {
            $user = session('USER_SESSION');
            $request = request();

            return self::create([
                'Username' => $user['UserName'] ?? null,
                'HanhDong' => $action,
                'KetQua' => $result,
                'ChiTiet' => $detail,
                'ControllerName' => $controller,
                'ActionName' => $actionName,
                'RequestMethod' => $request->method(),
                'Browser' => $request->header('User-Agent'),
                'Device' => 'Web',
                'HeDieuHanh' => PHP_OS,
                'IpAddress' => $request->ip(),
                'ThoiGian' => now()
            ]);
        } catch (\Throwable $e) {
            // Fail safe
            return null;
        }
    }
}
