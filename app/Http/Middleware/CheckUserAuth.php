<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware kiểm tra người dùng đã đăng nhập (bất kỳ vai trò nào).
 * Bảo vệ các route yêu cầu đăng nhập như đặt vé, xem lịch sử, thông tin cá nhân.
 */
class CheckUserAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('USER_SESSION');

        if (!$user) {
            return redirect()->route('login.index')
                ->with('error', 'Vui lòng đăng nhập để sử dụng chức năng này!');
        }

        return $next($request);
    }
}
