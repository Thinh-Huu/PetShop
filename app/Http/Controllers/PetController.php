<?php

namespace App\Http\Controllers;

use App\Models\ThuCung;
use App\Models\GiongLoaiThuCung;
use App\Models\LichTiemPhong;
use App\Models\BenhAn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PetController extends Controller
{
    /**
     * Check if request is an API request based on URL path
     */
    private function isApiRequest(Request $req): bool
    {
        return $req->is('api/*');
    }

    public function index(Request $req)
    {
        try {
            // Determine if this is an API request based on URL, not Accept header
            $isApiRequest = $req->is('api/*');

            // For web requests, check authentication
            if (!$isApiRequest) {
                if (!$req->user()) {
                    return redirect()->route('login')->with('error', 'Vui long dang nhap');
                }
            }

            $query = ThuCung::with(['giongloai', 'khachhang.taikhoan'])->withCount(['benhan', 'lichtiemphong']);

            // Get current user's customer ID
            $khachHangID = null;
            if ($req->user()) {
                // Try to get khachhang from relationship first
                $khachHang = $req->user()->khachhang;

                // If relationship doesn't exist, query directly
                if (!$khachHang) {
                    $khachHang = \App\Models\KhachHang::where('TaiKhoanID', $req->user()->TaiKhoanID)->first();
                }

                if ($khachHang) {
                    $khachHangID = $khachHang->KhachHangID;
                }
            }

            // Filter by current user's pets (both web and API)
            if ($khachHangID) {
                $query->where('KhachHangID', $khachHangID);
            } else {
                // User is not a customer or not authenticated
                if ($isApiRequest) {
                    // Return empty list for API
                    return response()->json([
                        'success' => true,
                        'message' => 'Lay danh sach thu cung thanh cong',
                        'data' => [
                            'current_page' => 1,
                            'data' => [],
                            'total' => 0,
                            'per_page' => 15,
                            'last_page' => 1,
                        ]
                    ]);
                } else {
                    // Return empty view for web
                    $pets = collect([]);
                    return view('pets.index', compact('pets'));
                }
            }

            // Filter by customer if provided (admin override - optional)
            if ($req->has('KhachHangID')) {
                $query->where('KhachHangID', $req->KhachHangID);
            }

            // Filter by breed if provided
            if ($req->has('GiongLoaiID')) {
                $query->where('GiongLoaiID', $req->GiongLoaiID);
            }

            // Search by name
            if ($req->has('search')) {
                $query->where('TenThuCung', 'like', '%' . $req->search . '%');
            }

            // Web request - return view
            if (!$this->isApiRequest($req)) {
                $pets = $query->get();
                return view('pets.index', compact('pets'));
            }

            // API request - return JSON with pagination
            $perPage = $req->get('per_page', 15);
            $pets = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Lay danh sach thu cung thanh cong',
                'data' => $pets
            ]);
        } catch (\Exception $e) {
            // Web request - show error page
            if (!$this->isApiRequest($req)) {
                return redirect()->back()->with('error', 'Loi khi lay danh sach: ' . $e->getMessage());
            }

            // API request - JSON error
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id, Request $req)
    {
        try {
            $pet = ThuCung::with(['giongloai', 'khachhang.taikhoan', 'datlichtiem', 'lichtiemphong.vacxin.dichvu'])->find($id);

            if (!$pet) {
                // Web request
                if (!$this->isApiRequest($req)) {
                    return redirect()->route('pets.index')->with('error', 'Khong tim thay thu cung');
                }
                // API request
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay thu cung'
                ], 404);
            }

            // Calculate promotion data for dichvusanpham in vaccination schedules
            if ($pet->lichtiemphong) {
                foreach ($pet->lichtiemphong as $schedule) {
                    if ($schedule->vacxin && $schedule->vacxin->dichvu) {
                        $service = $schedule->vacxin->dichvu;

                        // Get active promotions
                        $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function ($q) use ($service) {
                            $q->where('dichvu_sanpham.DV_SPID', $service->DV_SPID);
                        })
                            ->where('NgayBatDau', '<=', now())
                            ->where('NgayKetThuc', '>=', now())
                            ->where('TrangThai', 1)
                            ->get();

                        $discountPercent = 0;
                        foreach ($promotions as $promo) {
                            if ($promo->PhanTramGiamGia > $discountPercent) {
                                $discountPercent = $promo->PhanTramGiamGia;
                            }
                        }

                        // Add promotion data to service object
                        $service->discount_percent = (int)$discountPercent;
                        $service->has_discount = $discountPercent > 0;
                        $service->final_price = $discountPercent > 0
                            ? (int)($service->GiaBan * (1 - $discountPercent / 100))
                            : (int)$service->GiaBan;
                        $service->original_price = (int)$service->GiaBan;
                    }
                }
            }

            // Web request
            if (!$this->isApiRequest($req)) {
                return view('pets.show', compact('pet'));
            }

            // API request
            return response()->json([
                'success' => true,
                'message' => 'Lay thong tin thu cung thanh cong',
                'data' => $pet
            ]);
        } catch (\Exception $e) {
            // Web request
            if (!$this->isApiRequest($req)) {
                return redirect()->route('pets.index')->with('error', 'Loi khi lay thong tin: ' . $e->getMessage());
            }
            // API request
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay thong tin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $req)
    {
        // Auto-fill KhachHangID from logged in user (both web and API)
        if ($req->user()) {
            $khachHang = $req->user()->khachhang;
            if ($khachHang) {
                $req->merge(['KhachHangID' => $khachHang->KhachHangID]);
            }
        }

        $validator = Validator::make($req->all(), [
            'KhachHangID' => 'required|exists:KhachHang,KhachHangID',
            'TenThuCung' => 'required|string|max:255',
            'GiongLoaiID' => 'required|exists:GiongLoaiThuCung,GiongLoaiID',
            'NgaySinh' => 'nullable|date|before_or_equal:today',
            'CanNang' => 'nullable|numeric|min:0.1|max:50',
            // Accept both accented and ascii variants (Đực/Cái and Duc/Cai) to match form values
            'GioiTinh' => "nullable|in:Đực,Cái,Duc,Cai",
            'MoTa' => 'nullable|string',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'AnhDaiDien' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            // Web request
            if (!$this->isApiRequest($req)) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // API request
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Handle avatar upload (accept both 'Avatar' and 'AnhDaiDien')
            $avatarPath = null;
            $file = $req->hasFile('AnhDaiDien') ? $req->file('AnhDaiDien') : $req->file('Avatar');

            if ($file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                // Ensure the storage/pets directory exists
                $targetPath = public_path('storage/pets');
                if (!file_exists($targetPath)) {
                    mkdir($targetPath, 0755, true);
                }
                $file->move($targetPath, $filename);
                // Store with leading slash for consistent URL generation
                $avatarPath = '/storage/pets/' . $filename;
            }

            $createData = [
                'KhachHangID' => $req->KhachHangID,
                'TenThuCung' => $req->TenThuCung,
                'GiongLoaiID' => $req->GiongLoaiID,
                'NgaySinh' => $req->NgaySinh,
                'CanNang' => $req->CanNang,
                'GioiTinh' => $req->GioiTinh,
                'MoTa' => $req->MoTa,
                'MauLong' => $req->MauLong,
                'GhiChu' => $req->GhiChu,
            ];

            // Save to DB column `AnhDaiDienURL` (renamed from Avatar)
            if ($avatarPath) {
                $createData['AnhDaiDienURL'] = $avatarPath;
            }

            $pet = ThuCung::create($createData);

            DB::commit();

            // Web request
            if (!$this->isApiRequest($req)) {
                return redirect()->route('pets.index')->with('success', 'Them thu cung thanh cong');
            }

            // API request
            return response()->json([
                'success' => true,
                'message' => 'Them thu cung thanh cong',
                'data' => $pet->fresh()->load('giongloai')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            // Web request
            if (!$this->isApiRequest($req)) {
                return redirect()->back()->with('error', 'Them thu cung that bai: ' . $e->getMessage())->withInput();
            }

            // API request
            return response()->json([
                'success' => false,
                'message' => 'Them thu cung that bai: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'TenThuCung' => 'sometimes|required|string|max:255',
            'GiongLoaiID' => 'sometimes|required|exists:GiongLoaiThuCung,GiongLoaiID',
            'NgaySinh' => 'nullable|date|before_or_equal:today',
            'CanNang' => 'nullable|numeric|min:0.1|max:50',
            // Accept both accented and ascii variants (Đực/Cái and Duc/Cai)
            'GioiTinh' => "nullable|in:Đực,Cái,Duc,Cai",
            'MoTa' => 'nullable|string',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'AnhDaiDien' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            if (!$this->isApiRequest($req)) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $pet = ThuCung::find($id);

            if (!$pet) {
                if (!$this->isApiRequest($req)) {
                    return redirect()->route('pets.index')
                        ->with('error', 'Không tìm thấy thú cưng');
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thú cưng'
                ], 404);
            }

            DB::beginTransaction();

            // Handle avatar upload (accept both 'Avatar' and 'AnhDaiDien')
            $avatarPath = null;
            $file = $req->hasFile('AnhDaiDien') ? $req->file('AnhDaiDien') : $req->file('Avatar');

            if ($file) {
                // Delete old avatar if exists (DB column is AnhDaiDienURL)
                if ($pet->AnhDaiDienURL && file_exists(public_path($pet->AnhDaiDienURL))) {
                    unlink(public_path($pet->AnhDaiDienURL));
                }

                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                // Ensure the storage/pets directory exists
                $targetPath = public_path('storage/pets');
                if (!file_exists($targetPath)) {
                    mkdir($targetPath, 0755, true);
                }
                $file->move($targetPath, $filename);
                // Store with leading slash for consistent URL generation
                $avatarPath = '/storage/pets/' . $filename;
            }

            // Handle remove avatar flag
            if ($req->has('remove_avatar') && $req->remove_avatar == '1') {
                // Delete old avatar file if exists
                if ($pet->AnhDaiDienURL && file_exists(public_path($pet->AnhDaiDienURL))) {
                    unlink(public_path($pet->AnhDaiDienURL));
                }
                $avatarPath = null; // Clear avatar path
            }

            $updateData = $req->only([
                'TenThuCung',
                'GiongLoaiID',
                'NgaySinh',
                'CanNang',
                'GioiTinh',
                'MoTa',
                'MauLong',
                'GhiChu'
            ]);

            if ($avatarPath) {
                $updateData['AnhDaiDienURL'] = $avatarPath;
            } elseif ($req->has('remove_avatar') && $req->remove_avatar == '1') {
                $updateData['AnhDaiDienURL'] = null;
            }

            $pet->update($updateData);

            DB::commit();

            if (!$this->isApiRequest($req)) {
                return redirect()->route('pets.index')
                    ->with('success', 'Cập nhật thú cưng thành công');
            }

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thú cưng thành công',
                'data' => $pet->fresh()->load('giongloai')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            if (!$this->isApiRequest($req)) {
                return redirect()->back()
                    ->with('error', 'Cập nhật thất bại: ' . $e->getMessage());
            }

            return response()->json([
                'success' => false,
                'message' => 'Cập nhật thất bại: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $req, $id)
    {
        try {
            $pet = ThuCung::find($id);

            if (!$pet) {
                if (!$this->isApiRequest($req)) {
                    return redirect()->route('pets.index')
                        ->with('error', 'Không tìm thấy thú cưng');
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thú cưng'
                ], 404);
            }

            DB::beginTransaction();

            // Check for related appointments
            $hasAppointments = DB::table('datlich')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();

            if ($hasAppointments) {
                // Delete related appointments first
                DB::table('datlich')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->delete();
            }

            // Check for related vaccination schedules
            $hasVaccinationSchedules = DB::table('lichtiemphong')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();

            if ($hasVaccinationSchedules) {
                // Delete related vaccination schedules
                DB::table('lichtiemphong')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->delete();
            }

            // Check for related medical records
            $hasMedicalRecords = DB::table('benh_an')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();

            if ($hasMedicalRecords) {
                // Delete related medical records (and their follow-up appointments)
                $medicalRecordIds = DB::table('benh_an')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->pluck('BenhAnID');

                if ($medicalRecordIds->isNotEmpty()) {
                    // Delete follow-up appointments first
                    DB::table('lich_tai_kham')
                        ->whereIn('BenhAnID', $medicalRecordIds)
                        ->delete();

                    // Then delete medical records
                    DB::table('benh_an')
                        ->where('ThuCungID', $pet->ThuCungID)
                        ->delete();
                }
            }

            // Delete pet avatar if exists
            if (!empty($pet->AnhDaiDienURL) && file_exists(public_path($pet->AnhDaiDienURL))) {
                @unlink(public_path($pet->AnhDaiDienURL));
            }

            // Finally delete the pet
            $pet->delete();

            DB::commit();

            if (!$this->isApiRequest($req)) {
                return redirect()->route('pets.index')
                    ->with('success', 'Xóa thú cưng thành công');
            }

            return response()->json([
                'success' => true,
                'message' => 'Xóa thú cưng thành công'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            if (!$this->isApiRequest($req)) {
                return redirect()->route('pets.index')
                    ->with('error', 'Xóa thất bại: ' . $e->getMessage());
            }

            return response()->json([
                'success' => false,
                'message' => 'Xóa thất bại: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Frontend: list vaccination schedules for a given pet
     */
    public function schedules($petId, Request $req)
    {
        $pet = ThuCung::with(['giongloai', 'khachhang'])->find($petId);
        if (!$pet) {
            return redirect()->route('pets.index')->with('error', 'Không tìm thấy thú cưng');
        }

        // If the logged-in user is a customer, ensure they own the pet
        if ($req->user() && $req->user()->khachhang) {
            $kh = $req->user()->khachhang;
            if ($pet->KhachHangID != $kh->KhachHangID) {
                return redirect()->route('pets.index')->with('error', 'Bạn không có quyền xem lịch tiêm của thú cưng này');
            }
        }

        $schedules = LichTiemPhong::with(['vacxin.dichvu'])
            ->where('ThuCungID', $petId)
            ->orderBy('NgayTiemDuKien', 'desc')
            ->get();

        return view('pets.vaccination_schedules.index', compact('pet', 'schedules'));
    }

    /**
     * Frontend: show a single vaccination schedule detail
     */
    public function showSchedule($id, Request $req)
    {
        $schedule = LichTiemPhong::with(['vacxin.dichvu', 'thucung.giongloai', 'thucung.khachhang'])->find($id);
        if (!$schedule) {
            return redirect()->route('pets.index')->with('error', 'Không tìm thấy lịch tiêm');
        }

        // Authorization: customers may only view schedules for their own pets
        if ($req->user() && $req->user()->khachhang) {
            $kh = $req->user()->khachhang;
            if (!$schedule->thucung || $schedule->thucung->KhachHangID != $kh->KhachHangID) {
                return redirect()->route('pets.index')->with('error', 'Bạn không có quyền xem lịch tiêm này');
            }
        }

        return view('pets.vaccination_schedules.show', compact('schedule'));
    }

    public function getBreeds()
    {
        try {
            $breeds = GiongLoaiThuCung::all();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách giống loài thành công',
                'data' => $breeds
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi khi lấy danh sách: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get health records for a pet
     */
    public function getPetHealthRecords($petId, Request $req)
    {
        try {
            $pet = ThuCung::find($petId);
            if (!$pet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thú cưng'
                ], 404);
            }

            // Check ownership
            $user = $req->user();
            if ($user && $user->khachhang) {
                if ($pet->KhachHangID != $user->khachhang->KhachHangID) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền xem bệnh án của thú cưng này'
                    ], 403);
                }
            }

            $benhans = $pet->benhan()->with(['nhanvien'])->orderByDesc('NgayKham')->get();

            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách bệnh án thành công',
                'data' => $benhans
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi tải bệnh án: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Show health record detail
     */
    public function showHealthRecord($id, Request $req)
    {
        try {
            $benhAn = BenhAn::with(['thucung.giongloai', 'nhanvien', 'chuandoan', 'donthuoc', 'ketquaxetnghiem', 'lichtaikham'])->find($id);
            if (!$benhAn) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy bệnh án'
                ], 404);
            }

            // Ownership check
            $user = $req->user();
            if ($user && $user->khachhang) {
                if ($benhAn->ThuCungID && $benhAn->thucung && $benhAn->thucung->KhachHangID != $user->khachhang->KhachHangID) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Bạn không có quyền xem bệnh án này'
                    ], 403);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Lấy chi tiết bệnh án thành công',
                'data' => $benhAn
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi tải chi tiết bệnh án: ' . $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // WEB ROUTES - View Methods
    // ============================================

    /**
     * Show create pet form
     */
    public function create()
    {
        $breeds = GiongLoaiThuCung::all();
        return view('pets.create', compact('breeds'));
    }

    /**
     * Show edit pet form
     */
    public function edit($id)
    {
        $pet = ThuCung::findOrFail($id);
        $breeds = GiongLoaiThuCung::all();
        return view('pets.edit', compact('pet', 'breeds'));
    }
}
