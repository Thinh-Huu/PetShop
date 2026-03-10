<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PhanQuyen;


class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Nếu chưa đăng nhập
        if (!$user) {
            return redirect()->route('login');
        }

        // Lấy quyền người dùng
        $phanquyen = PhanQuyen::where('TaiKhoanID', $user->TaiKhoanID)
            ->with('vaitro')
            ->first();

        // Nếu không có quyền hoặc không phải Admin
        if (!$phanquyen || $phanquyen->vaitro->TenVaiTro !== 'Admin') {
            return redirect('/')->with('error', 'Bạn không có quyền truy cập trang quản trị.');
        }

        // Cho phép đi tiếp
        return $next($request);
    }
}
