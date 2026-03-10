<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaiKhoan;
use App\Models\NhanVien;
use App\Models\VaiTro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $req)
    {
        // Return empty view, data will be loaded via API
        return view('admin.users.index');
    }

    public function create()
    {
        $roles = VaiTro::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'Email' => 'required|email|unique:TaiKhoan,Email',
            'MatKhau' => 'required|min:6',
            'HoTen' => 'required'
        ]);

        // Debug: Log request data
        Log::info('Creating user with roles:', [
            'roles' => $req->roles,
            'roles_type' => gettype($req->roles),
            'roles_is_array' => is_array($req->roles)
        ]);

        DB::transaction(function () use ($req) {
            $tk = TaiKhoan::create([
                'Email' => $req->Email,
                'MatKhauHash' => bcrypt($req->MatKhau),
                'SoDienThoai' => $req->SoDienThoai,
                'TrangThai' => 1,
            ]);

            // Auto verify accounts created by admin - set after creation to ensure it's saved
            $tk->email_verified_at = \Carbon\Carbon::now();
            $tk->save();

            // Assign roles first
            if ($req->roles) {
                $tk->vaitros()->sync($req->roles);
            }

            // Check if "Khách hàng" role is assigned (ID = 4)
            $isCustomer = false;
            if ($req->roles) {
                // Convert to array if string
                $roles = is_array($req->roles) ? $req->roles : [$req->roles];

                $customerRole = VaiTro::where('TenVaiTro', 'Khách hàng')->first();

                Log::info('Checking customer role:', [
                    'roles' => $roles,
                    'customerRole' => $customerRole,
                    'in_array_result' => $customerRole ? in_array($customerRole->VaiTroID, array_map('intval', $roles)) : false
                ]);

                if ($customerRole && in_array($customerRole->VaiTroID, array_map('intval', $roles))) {
                    $isCustomer = true;
                }
            }

            Log::info('Creating user type:', ['isCustomer' => $isCustomer]);

            // Create KhachHang or NhanVien based on role
            if ($isCustomer) {
                \App\Models\KhachHang::create([
                    'TaiKhoanID' => $tk->TaiKhoanID,
                    'HoTen' => $req->HoTen,
                    'DiaChiGiaoHang' => $req->DiaChi
                ]);
            } else {
                NhanVien::create([
                    'TaiKhoanID' => $tk->TaiKhoanID,
                    'HoTen' => $req->HoTen,
                    'DiaChi' => $req->DiaChi
                ]);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'Đã tạo tài khoản thành công');
    }

    public function edit($id)
    {
        $user = TaiKhoan::with('vaitros', 'nhanvien')->findOrFail($id);
        $roles = VaiTro::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $req, $id)
    {
        $user = TaiKhoan::findOrFail($id);

        $req->validate([
            'Email' => 'required|email|unique:TaiKhoan,Email,' . $id . ',TaiKhoanID',
            'HoTen' => 'required'
        ]);

        $user->Email = $req->Email;
        $user->SoDienThoai = $req->SoDienThoai;
        if ($req->MatKhau) $user->MatKhauHash = bcrypt($req->MatKhau);
        $user->save();

        // Update NhanVien info
        if ($user->nhanvien) {
            $user->nhanvien->update([
                'HoTen' => $req->HoTen,
                'DiaChi' => $req->DiaChi
            ]);
        }

        if ($req->roles) $user->vaitros()->sync($req->roles);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            // 1. Delete PhanQuyen records first (roles assignment)
            DB::table('phanquyen')->where('TaiKhoanID', $id)->delete();

            // 2. Check if user is a customer and delete related data
            $khachHang = DB::table('khachhang')->where('TaiKhoanID', $id)->first();
            if ($khachHang) {
                // Get all orders of this customer
                $orders = DB::table('donhang')->where('KhachHangID', $khachHang->KhachHangID)->get();
                if ($orders->count() > 0) {
                    foreach ($orders as $order) {
                        // Delete order details
                        DB::table('chitietdonhang')->where('DonHangID', $order->DonHangID)->delete();

                        // Delete invoices
                        DB::table('hoadon')->where('DonHangID', $order->DonHangID)->delete();
                    }

                    // Delete all orders
                    DB::table('donhang')->where('KhachHangID', $khachHang->KhachHangID)->delete();
                }

                // Delete reviews
                DB::table('danhgia')->where('KhachHangID', $khachHang->KhachHangID)->delete();

                // Check if customer has pets
                $pets = DB::table('thucung')->where('KhachHangID', $khachHang->KhachHangID)->get();
                if ($pets->count() > 0) {
                    foreach ($pets as $pet) {
                        // Check and delete vaccination schedules if exist
                        $hasVaccinationSchedules = DB::table('lichtiemphong')->where('ThuCungID', $pet->ThuCungID)->exists();
                        if ($hasVaccinationSchedules) {
                            DB::table('lichtiemphong')->where('ThuCungID', $pet->ThuCungID)->delete();
                        }

                        // Check and delete medical records if exist
                        $hasMedicalRecords = DB::table('benh_an')->where('ThuCungID', $pet->ThuCungID)->exists();
                        if ($hasMedicalRecords) {
                            DB::table('benh_an')->where('ThuCungID', $pet->ThuCungID)->delete();
                        }

                        // Check and delete appointment schedules if exist
                        $hasAppointments = DB::table('datlich')->where('ThuCungID', $pet->ThuCungID)->exists();
                        if ($hasAppointments) {
                            DB::table('datlich')->where('ThuCungID', $pet->ThuCungID)->delete();
                        }
                    }

                    // Delete all pets
                    DB::table('thucung')->where('KhachHangID', $khachHang->KhachHangID)->delete();
                }

                // Delete customer record
                DB::table('khachhang')->where('TaiKhoanID', $id)->delete();
            }

            // 3. Delete related nhanvien record if exists
            $hasNhanVien = DB::table('nhanvien')->where('TaiKhoanID', $id)->exists();
            if ($hasNhanVien) {
                DB::table('nhanvien')->where('TaiKhoanID', $id)->delete();
            }

            // 4. Finally delete the account
            DB::table('taikhoan')->where('TaiKhoanID', $id)->delete();

            DB::commit();
            return back()->with('success', 'Xóa tài khoản thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Xóa thất bại: ' . $e->getMessage());
        }
    }
}
