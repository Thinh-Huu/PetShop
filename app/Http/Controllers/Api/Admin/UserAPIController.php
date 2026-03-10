<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaiKhoan;
use App\Models\NhanVien;
use App\Models\KhachHang;
use App\Models\VaiTro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class UserAPIController extends Controller
{
    /**
     * Get all users with pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 20);
            $search = $request->get('search', '');
            $roleFilter = $request->get('role', '');

            $query = TaiKhoan::with('vaitros', 'nhanvien', 'khachhang');

            // Search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('Email', 'like', "%{$search}%")
                        ->orWhere('SoDienThoai', 'like', "%{$search}%")
                        ->orWhereHas('nhanvien', function ($q) use ($search) {
                            $q->where('HoTen', 'like', "%{$search}%");
                        })
                        ->orWhereHas('khachhang', function ($q) use ($search) {
                            $q->where('HoTen', 'like', "%{$search}%");
                        });
                });
            }

            // Role filter
            if (!empty($roleFilter) && is_numeric($roleFilter)) {
                $query->whereExists(function ($q) use ($roleFilter) {
                    $q->select(DB::raw(1))
                        ->from('PhanQuyen')
                        ->whereColumn('PhanQuyen.TaiKhoanID', 'taikhoan.TaiKhoanID')
                        ->where('PhanQuyen.VaiTroID', (int)$roleFilter);
                });
            }

            $users = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $users->items(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading users: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải danh sách người dùng: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user by ID
     */
    public function show($id)
    {
        try {
            $user = TaiKhoan::with('vaitros', 'nhanvien', 'khachhang')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
    }

    /**
     * Create new user (employee)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Email' => 'required|email|unique:TaiKhoan,Email',
            'MatKhau' => 'required|min:6',
            'HoTen' => 'required',
            'SoDienThoai' => 'nullable|string',
            'DiaChi' => 'nullable|string',
            'roles' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create TaiKhoan
            $taikhoan = TaiKhoan::create([
                'Email' => $request->Email,
                'MatKhauHash' => bcrypt($request->MatKhau),
                'SoDienThoai' => $request->SoDienThoai,
                'TrangThai' => 1,
                'email_verified_at' => \Carbon\Carbon::now() // Auto-verify admin-created accounts
            ]);

            // Assign roles first
            if ($request->roles) {
                $taikhoan->vaitros()->sync($request->roles);
            }

            // Check if "Khách hàng" role is assigned
            $isCustomer = false;
            if ($request->roles) {
                $customerRole = VaiTro::where('TenVaiTro', 'Khách hàng')->first();
                if ($customerRole && in_array($customerRole->VaiTroID, $request->roles)) {
                    $isCustomer = true;
                }
            }

            // Create KhachHang or NhanVien based on role
            if ($isCustomer) {
                \App\Models\KhachHang::create([
                    'TaiKhoanID' => $taikhoan->TaiKhoanID,
                    'HoTen' => $request->HoTen,
                    'DiaChiGiaoHang' => $request->DiaChi
                ]);
            } else {
                NhanVien::create([
                    'TaiKhoanID' => $taikhoan->TaiKhoanID,
                    'HoTen' => $request->HoTen,
                    'DiaChi' => $request->DiaChi
                ]);
            }

            DB::commit();

            // Reload with relationships
            $taikhoan->load('vaitros', 'nhanvien');

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $taikhoan
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'Email' => 'required|email|unique:TaiKhoan,Email,' . $id . ',TaiKhoanID',
            'HoTen' => 'required',
            'MatKhau' => 'nullable|min:6',
            'SoDienThoai' => 'nullable|string',
            'DiaChi' => 'nullable|string',
            'roles' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = TaiKhoan::findOrFail($id);

            DB::beginTransaction();

            // Update TaiKhoan
            $user->Email = $request->Email;
            $user->SoDienThoai = $request->SoDienThoai;

            if ($request->MatKhau) {
                $user->MatKhauHash = bcrypt($request->MatKhau);
            }

            $user->save();

            // Update NhanVien or KhachHang
            if ($user->nhanvien) {
                $user->nhanvien->update([
                    'HoTen' => $request->HoTen,
                    'DiaChi' => $request->DiaChi
                ]);
            } elseif ($user->khachhang) {
                $user->khachhang->update([
                    'HoTen' => $request->HoTen,
                    'DiaChiGiaoHang' => $request->DiaChi
                ]);
            }

            // Update roles
            if ($request->has('roles')) {
                $user->vaitros()->sync($request->roles);
            }

            DB::commit();

            // Reload with relationships
            $user->load('vaitros', 'nhanvien');

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user with cascade deletion
     */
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

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all roles
     */
    public function getRoles()
    {
        try {
            $roles = VaiTro::all();

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
