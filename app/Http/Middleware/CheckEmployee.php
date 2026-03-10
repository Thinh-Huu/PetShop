<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PhanQuyen;

class CheckEmployee
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Chưa đăng nhập'], 401);
        }

        $phanquyen = PhanQuyen::where('TaiKhoanID', $user->TaiKhoanID)
            ->with('vaitro')
            ->first();

        if (!$phanquyen) {
            return response()->json(['message' => 'Không có quyền truy cập'], 403);
        }

        $role = $phanquyen->vaitro->TenVaiTro ?? '';

        // Cho phép Admin hoặc Nhân viên
        if (!in_array($role, ['Admin', 'Nhân viên'])) {
            return response()->json(['message' => 'Không có quyền truy cập'], 403);
        }

        return $next($request);
    }
}
