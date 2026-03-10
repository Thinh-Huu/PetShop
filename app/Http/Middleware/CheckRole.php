<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PhanQuyen;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('login');
        }

        $phanquyen = PhanQuyen::where('TaiKhoanID', $user->TaiKhoanID)
            ->with('vaitro')
            ->first();

        if (!$phanquyen) {
            return redirect('/')->with('error', 'Không có quyền truy cập.');
        }

        $roleName = $phanquyen->vaitro->TenVaiTro;
        if (!in_array($roleName, $roles)) {
            return redirect('/')->with('error', 'Không có quyền truy cập.');
        }

        return $next($request);
    }
}