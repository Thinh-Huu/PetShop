<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhanVien;
use App\Models\TaiKhoan;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = NhanVien::with('taikhoan')->paginate(15);
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $req)
    {
        $req->validate([
            'HoTen' => 'required|string|max:255',
            'Email' => 'required|email|unique:TaiKhoan,Email',
            'MatKhau' => 'required|min:6',
            'DiaChi' => 'nullable|string|max:255',
            'NgaySinh' => 'nullable|date'
        ]);

        DB::beginTransaction();
        try {
            $tk = TaiKhoan::create([
                'Email' => $req->Email,
                'MatKhauHash' => bcrypt($req->MatKhau),
                'TrangThai' => 1,
            ]);

            // Gán vai trò Nhân viên (id = 3)
            PhanQuyen::create([
                'TaiKhoanID' => $tk->TaiKhoanID,
                'VaiTroID' => 3,
            ]);

            NhanVien::create([
                'TaiKhoanID' => $tk->TaiKhoanID,
                'HoTen' => $req->HoTen,
                'DiaChi' => $req->DiaChi,
                'NgaySinh' => $req->NgaySinh
            ]);

            DB::commit();
            return redirect()->route('admin.employees.index')->with('success', 'Thêm nhân viên thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $employee = NhanVien::with('taikhoan')->findOrFail($id);
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'HoTen' => 'required|string|max:255',
            'Email' => 'required|email',
            'DiaChi' => 'nullable|string|max:255',
            'NgaySinh' => 'nullable|date'
        ]);

        $nv = NhanVien::with('taikhoan')->findOrFail($id);
        $tk = $nv->taikhoan;

        $nv->update([
            'HoTen' => $req->HoTen,
            'DiaChi' => $req->DiaChi,
            'NgaySinh' => $req->NgaySinh,
        ]);

        if ($tk && $tk->Email !== $req->Email) {
            $tk->Email = $req->Email;
            $tk->save();
        }

        return redirect()->route('admin.employees.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        $nv = NhanVien::with('taikhoan')->findOrFail($id);
        $tk = $nv->taikhoan;

        if ($tk) {
            PhanQuyen::where('TaiKhoanID', $tk->TaiKhoanID)->delete();
            $tk->delete();
        }

        $nv->delete();
        return back()->with('success', 'Đã xóa nhân viên');
    }
}
