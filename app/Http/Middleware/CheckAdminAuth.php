<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware kiểm tra người dùng đã đăng nhập và có quyền Admin.
 * Bảo vệ toàn bộ các route Admin khỏi truy cập trái phép.
 */
class CheckAdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('USER_SESSION');

        // Chưa đăng nhập
        if (!$user) {
            return redirect()->route('login.index')
                ->with('error', 'Vui lòng đăng nhập để tiếp tục!');
        }

        // Đã đăng nhập nhưng không phải Admin (GroupID = 1)
        if ((string)$user['GroupID'] !== '1') {
            abort(403, 'Bạn không có quyền truy cập trang Quản trị!');
        }

        return $next($request);
    }
}
