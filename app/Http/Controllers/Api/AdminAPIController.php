<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoaiDichVu;
use App\Models\DichVuSanPham;
use App\Models\KhachHang;
use App\Models\DonHang;
use App\Models\VacXin;
use App\Models\KhuyenMai;
use App\Models\DanhGia;
use App\Models\ThanhToan;
use App\Models\ThuCung;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AdminAPIController extends Controller
{
    // === 🧩 TIỆN ÍCH ===
    private function success($message, $data = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    private function error($message, $code = 500)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message
        ], $code);
    }

    // === 🧭 LOẠI DỊCH VỤ ===
    public function categories()
    {
        try {
            $data = LoaiDichVu::orderByDesc('LoaiDV_SPID')->get();
            return $this->success('Danh sách loại dịch vụ', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách loại dịch vụ');
        }
    }

    public function storeCategory(Request $r)
    {
        try {
            $r->validate(['TenLoai' => 'required|string|max:255']);
            $item = LoaiDichVu::create($r->only('TenLoai', 'MoTa'));
            return $this->success('Đã thêm loại dịch vụ mới', $item, 201);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể thêm loại dịch vụ');
        }
    }

    public function updateCategory(Request $r, $id)
    {
        try {
            $item = LoaiDichVu::findOrFail($id);
            $item->update($r->only('TenLoai', 'MoTa'));
            return $this->success('Cập nhật loại dịch vụ thành công', $item);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy loại dịch vụ', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Lỗi khi cập nhật loại dịch vụ');
        }
    }

    public function deleteCategory($id)
    {
        try {
            LoaiDichVu::destroy($id);
            return $this->success('Đã xóa loại dịch vụ');
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể xóa loại dịch vụ');
        }
    }

    // === 💈 DỊCH VỤ / SẢN PHẨM ===
    public function products()
    {
        try {
            $data = DichVuSanPham::with('loai')->orderByDesc('DV_SPID')->get();
            return $this->success('Danh sách sản phẩm', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách sản phẩm');
        }
    }

    public function storeProduct(Request $r)
    {
        try {
            $r->validate([
                'Ten' => 'required|string|max:255',
                'GiaBan' => 'required|numeric|min:0'
            ]);

            $p = DichVuSanPham::create($r->only('Ten', 'MoTa', 'GiaBan', 'LoaiDV_SPID', 'SoLuongTon'));
            return $this->success('Đã thêm sản phẩm mới', $p, 201);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể thêm sản phẩm');
        }
    }

    public function updateProduct(Request $r, $id)
    {
        try {
            $p = DichVuSanPham::findOrFail($id);
            $p->update($r->only('Ten', 'MoTa', 'GiaBan', 'LoaiDV_SPID', 'SoLuongTon'));
            return $this->success('Cập nhật sản phẩm thành công', $p);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy sản phẩm', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể cập nhật sản phẩm');
        }
    }

    public function deleteProduct($id)
    {
        try {
            DichVuSanPham::destroy($id);
            return $this->success('Đã xóa sản phẩm');
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể xóa sản phẩm');
        }
    }

    // === 💉 VACCINE ===
    public function vaccines()
    {
        try {
            $perPage = (int) request()->get('per_page', 15);
            $page = (int) request()->get('page', 1);
            $search = request()->get('search', '');
            $productId = request()->get('product_id', null);
            $dateFrom = request()->get('date_from') ?: null;
            $dateTo = request()->get('date_to') ?: null;
            $priceMin = request()->get('price_min');
            $priceMax = request()->get('price_max');
            if ($priceMin === '') $priceMin = null;
            if ($priceMax === '') $priceMax = null;

            $query = VacXin::with('dichvu');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('VacXinID', 'like', "%{$search}%")
                        ->orWhere('NuocSanXuat', 'like', "%{$search}%")
                        ->orWhere('NgaySanXuat', 'like', "%{$search}%")
                        ->orWhereHas('dichvu', function ($q2) use ($search) {
                            $q2->where('Ten', 'like', "%{$search}%")
                                ->orWhere('MaDV_SP', 'like', "%{$search}%");
                        });
                });
            }

            if ($productId) {
                $query->where('DV_SPID', $productId);
            }

            // filter by production date (NgaySanXuat)
            if ($dateFrom || $dateTo) {
                if ($dateFrom && $dateTo) {
                    $query->whereBetween('NgaySanXuat', [$dateFrom, $dateTo]);
                } elseif ($dateFrom) {
                    $query->where('NgaySanXuat', '>=', $dateFrom);
                } elseif ($dateTo) {
                    $query->where('NgaySanXuat', '<=', $dateTo);
                }
            }

            // filter by product price (GiaBan)
            if ($priceMin !== null || $priceMax !== null) {
                $query->whereHas('dichvu', function ($q) use ($priceMin, $priceMax) {
                    if ($priceMin !== null && $priceMax !== null) {
                        $q->whereBetween('GiaBan', [$priceMin, $priceMax]);
                    } elseif ($priceMin !== null) {
                        $q->where('GiaBan', '>=', $priceMin);
                    } elseif ($priceMax !== null) {
                        $q->where('GiaBan', '<=', $priceMax);
                    }
                });
            }

            // Default sort: VacXinID ascending (low to high)
            $p = $query->orderBy('VacXinID', 'asc')->paginate($perPage, ['*'], 'page', $page);

            $items = $p->items();
            $items = array_map(function ($it) {
                return [
                    'VacXinID' => $it->VacXinID,
                    'DV_SPID' => $it->DV_SPID,
                    'Ten' => optional($it->dichvu)->Ten ?? null,
                    'MaDV_SP' => optional($it->dichvu)->MaDV_SP ?? null,
                    'NuocSanXuat' => $it->NuocSanXuat,
                    'NgaySanXuat' => $it->NgaySanXuat,
                    'ThoiHanSuDung' => $it->ThoiHanSuDung,
                    'GiaBan' => optional($it->dichvu)->GiaBan ?? null
                ];
            }, $items);

            return response()->json([
                'success' => true,
                'data' => $items,
                'pagination' => [
                    'current_page' => $p->currentPage(),
                    'last_page' => $p->lastPage(),
                    'per_page' => $p->perPage(),
                    'total' => $p->total(),
                    'from' => $p->firstItem(),
                    'to' => $p->lastItem()
                ]
            ]);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách vaccine');
        }
    }

    public function storeVaccine(Request $r)
    {
        try {
            $r->validate(['TenVacXin' => 'required|string|max:255']);
            $v = VacXin::create($r->only('TenVacXin', 'NuocSX', 'Gia', 'HanSuDung'));
            return $this->success('Đã thêm vaccine mới', $v, 201);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể thêm vaccine');
        }
    }

    public function updateVaccine(Request $r, $id)
    {
        try {
            $v = VacXin::findOrFail($id);
            $v->update($r->only('TenVacXin', 'NuocSX', 'Gia', 'HanSuDung'));
            return $this->success('Cập nhật vaccine thành công', $v);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy vaccine', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể cập nhật vaccine');
        }
    }

    public function deleteVaccine($id)
    {
        try {
            VacXin::destroy($id);
            return $this->success('Đã xóa vaccine');
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể xóa vaccine');
        }
    }

    // === KHÁCH HÀNG ===
    public function customers()
    {
        try {
            $data = KhachHang::with('taikhoan')->orderByDesc('KhachHangID')->get();
            return $this->success('Danh sách khách hàng', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách khách hàng');
        }
    }

    // === 🐾 THÚ CƯNG ===
    public function pets()
    {
        try {
            // Support paginated admin listing with optional search filter (frontend sends `q` and `page`)
            $perPage = (int) request()->get('per_page', 15);
            $page = (int) request()->get('page', 1);
            $q = trim((string) request()->get('q', ''));

            $query = ThuCung::with(['giongloai', 'khachhang.taikhoan'])->orderBy('ThuCungID', 'asc');

            if ($q !== '') {
                $query->where(function ($qq) use ($q) {
                    $qq->where('TenThuCung', 'like', "%{$q}%")
                        ->orWhere('ThuCungID', 'like', "%{$q}%")
                        ->orWhere('MauLong', 'like', "%{$q}%")
                        ->orWhere('GhiChu', 'like', "%{$q}%")
                        ->orWhereHas('giongloai', function ($q2) use ($q) {
                            $q2->where('TenGiongLoai', 'like', "%{$q}%");
                        })
                        ->orWhereHas('khachhang', function ($q3) use ($q) {
                            $q3->where('HoTen', 'like', "%{$q}%")
                                ->orWhereHas('taikhoan', function ($q4) use ($q) {
                                    $q4->where('HoTen', 'like', "%{$q}%")
                                        ->orWhere('Email', 'like', "%{$q}%");
                                });
                        });
                });
            }

            $paginator = $query->paginate($perPage, ['*'], 'page', $page);

            // add computed owner_name and normalize avatar URL in the paginated collection
            $paginator->getCollection()->transform(function ($p) {
                $ownerName = null;
                if (!empty($p->khachhang)) {
                    $kh = $p->khachhang;
                    $ownerName = optional($kh->taikhoan)->HoTen ?: ($kh->HoTen ?? optional($kh->taikhoan)->Email ?: null);
                }
                $p->owner_name = $ownerName ?: null;

                if (!empty($p->AnhDaiDienURL) && !preg_match('/^https?:\/\//', $p->AnhDaiDienURL)) {
                    if (strpos($p->AnhDaiDienURL, 'storage/') === 0) {
                        $p->AnhDaiDienURL = '/' . ltrim($p->AnhDaiDienURL, '/');
                    } elseif (strpos($p->AnhDaiDienURL, '/storage/') === 0) {
                        // leave
                    } else {
                        $p->AnhDaiDienURL = Storage::url($p->AnhDaiDienURL);
                    }
                }

                return $p;
            });

            return $this->success('Danh sách thú cưng', $paginator);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách thú cưng');
        }
    }

    public function storePet(Request $r)
    {
        $r->validate([
            'TenThuCung' => 'required|string|max:255',
            'GiongLoaiID' => 'required|integer',
            'KhachHangID' => 'required|integer',
            'NgaySinh' => 'nullable|date|before_or_equal:today',
            'GioiTinh' => 'required|string',
            'AnhDaiDien' => 'nullable|image|max:2048'
        ], [
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày trong tương lai.'
        ]);

        $data = $r->only('TenThuCung', 'GiongLoaiID', 'KhachHangID', 'NgaySinh', 'MauLong', 'GhiChu', 'GioiTinh');
        if ($r->hasFile('AnhDaiDien') && $r->file('AnhDaiDien')->isValid()) {
            // follow the public-facing pet flow: move uploaded file to public/storage/pets and store DB path 'storage/pets/{filename}'
            $file = $r->file('AnhDaiDien');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/pets'), $filename);
            $data['AnhDaiDienURL'] = 'storage/pets/' . $filename;
        }

        $pet = ThuCung::create($data);
        return response()->json(['msg' => 'Đã thêm thú cưng', 'data' => $pet]);
    }

    public function updatePet(Request $r, $id)
    {
        $pet = ThuCung::findOrFail($id);
        $r->validate([
            'TenThuCung' => 'sometimes|required|string|max:255',
            'GiongLoaiID' => 'sometimes|required|integer',
            'KhachHangID' => 'sometimes|required|integer',
            'NgaySinh' => 'nullable|date|before_or_equal:today',
            'GioiTinh' => 'required|string',
            'AnhDaiDien' => 'nullable|image|max:2048'
        ], [
            'NgaySinh.before_or_equal' => 'Ngày sinh không được là ngày trong tương lai.'
        ]);

        $data = $r->only('TenThuCung', 'GiongLoaiID', 'NgaySinh', 'MauLong', 'CanNang', 'GhiChu', 'GioiTinh');
        if ($r->hasFile('AnhDaiDien') && $r->file('AnhDaiDien')->isValid()) {
            // delete old avatar if present and exists in public path
            if (!empty($pet->AnhDaiDienURL) && file_exists(public_path($pet->AnhDaiDienURL))) {
                @unlink(public_path($pet->AnhDaiDienURL));
            }

            $file = $r->file('AnhDaiDien');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/pets'), $filename);
            $data['AnhDaiDienURL'] = 'storage/pets/' . $filename;
        }
        $pet->update($data);
        return response()->json(['msg' => 'Cập nhật thành công', 'data' => $pet]);
    }

    public function deletePet($id)
    {
        try {
            $pet = ThuCung::findOrFail($id);
            
            // Check for related appointments
            $hasAppointments = \Illuminate\Support\Facades\DB::table('datlich')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();
            
            if ($hasAppointments) {
                // Delete related appointments first
                \Illuminate\Support\Facades\DB::table('datlich')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->delete();
            }
            
            // Check for related vaccination schedules
            $hasVaccinationSchedules = \Illuminate\Support\Facades\DB::table('lichtiemphong')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();
            
            if ($hasVaccinationSchedules) {
                // Delete related vaccination schedules
                \Illuminate\Support\Facades\DB::table('lichtiemphong')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->delete();
            }
            
            // Check for related medical records
            $hasMedicalRecords = \Illuminate\Support\Facades\DB::table('benh_an')
                ->where('ThuCungID', $pet->ThuCungID)
                ->exists();
            
            if ($hasMedicalRecords) {
                // Delete related medical records (and their follow-up appointments)
                $medicalRecordIds = \Illuminate\Support\Facades\DB::table('benh_an')
                    ->where('ThuCungID', $pet->ThuCungID)
                    ->pluck('BenhAnID');
                
                if ($medicalRecordIds->isNotEmpty()) {
                    // Delete follow-up appointments first
                    \Illuminate\Support\Facades\DB::table('lich_tai_kham')
                        ->whereIn('BenhAnID', $medicalRecordIds)
                        ->delete();
                    
                    // Then delete medical records
                    \Illuminate\Support\Facades\DB::table('benh_an')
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
            
            return response()->json(['msg' => 'Đã xóa thú cưng']);
        } catch (\Exception $e) {
            Log::error('Error deleting pet: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể xóa thú cưng: ' . $e->getMessage()
            ], 500);
        }
    }

    // === 🩺 HỒ SƠ SỨC KHỎE (BenhAn) ===
    public function medicalRecords(Request $r)
    {
        try {
            $q = $r->query('q');
            $perPage = $r->query('per_page', 15);
            // eager load nested relations: pet -> owner -> account and pet breed
            $query = \App\Models\BenhAn::with(['thucung.khachhang.taikhoan', 'thucung.giongloai', 'nhanvien'])->orderByDesc('BenhAnID');
            if ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('TrieuChung', 'like', "%{$q}%")
                        ->orWhere('ChanDoanSoBo', 'like', "%{$q}%");
                });
            }
            $data = $query->paginate($perPage);

            // add a computed owner_name on each record to ensure frontend shows owner's name
            $data->getCollection()->transform(function ($b) {
                $ownerName = null;
                if (!empty($b->thucung) && !empty($b->thucung->khachhang)) {
                    $kh = $b->thucung->khachhang;
                    // prefer linked account name, then khachhang.HoTen, then email
                    $ownerName = optional($kh->taikhoan)->HoTen ?: ($kh->HoTen ?? ($kh->Email ?? null));
                }
                $b->owner_name = $ownerName ?: null;
                return $b;
            });

            return $this->success('Danh sách hồ sơ sức khỏe', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách hồ sơ sức khỏe');
        }
    }

    public function showMedicalRecord($id)
    {
        try {
            $item = \App\Models\BenhAn::with(['thucung.khachhang.taikhoan', 'thucung.giongloai', 'nhanvien', 'chuandoan', 'donthuoc', 'ketquaxetnghiem'])->findOrFail($id);
            // attach owner_name for single item too
            $ownerName = null;
            if (!empty($item->thucung) && !empty($item->thucung->khachhang)) {
                $kh = $item->thucung->khachhang;
                $ownerName = optional($kh->taikhoan)->HoTen ?: ($kh->HoTen ?? ($kh->Email ?? null));
            }
            $item->owner_name = $ownerName ?: null;

            return $this->success('Chi tiết hồ sơ', $item);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy hồ sơ', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Lỗi khi tải hồ sơ');
        }
    }

    public function storeMedicalRecord(Request $r)
    {
        $r->validate([
            'ThuCungID' => 'required|integer',
            'NhanVienID' => 'nullable|integer',
            'NgayKham' => 'nullable|date',
            'TrieuChung' => 'nullable|string',
            'ChanDoanSoBo' => 'nullable|string',
        ]);

        $payload = $r->only(['ThuCungID', 'NhanVienID', 'NgayKham', 'TrieuChung', 'ChanDoanSoBo', 'GhiChu', 'TrangThai']);
        if (!\Illuminate\Support\Facades\Schema::hasColumn('benh_an', 'GhiChu')) {
            unset($payload['GhiChu']);
        }
        $benhan = \App\Models\BenhAn::create($payload);
        return response()->json(['msg' => 'Đã tạo hồ sơ', 'data' => $benhan], 201);
    }

    public function updateMedicalRecord(Request $r, $id)
    {
        $benhan = \App\Models\BenhAn::findOrFail($id);
        $payload = $r->only(['ThuCungID', 'NhanVienID', 'NgayKham', 'TrieuChung', 'ChanDoanSoBo', 'GhiChu', 'TrangThai']);
        if (!\Illuminate\Support\Facades\Schema::hasColumn('benh_an', 'GhiChu')) {
            unset($payload['GhiChu']);
        }
        $benhan->update($payload);
        return response()->json(['msg' => 'Cập nhật hồ sơ thành công', 'data' => $benhan]);
    }

    public function deleteMedicalRecord($id)
    {
        \App\Models\BenhAn::destroy($id);
        return response()->json(['msg' => 'Đã xóa hồ sơ']);
    }

    // === 📦 ĐƠN HÀNG ===
    public function orders()
    {
        try {
            $data = DonHang::with(['khachhang', 'thanhtoan'])->orderByDesc('DonHangID')->get();
            return $this->success('Danh sách đơn hàng', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách đơn hàng');
        }
    }

    // === 🎁 KHUYẾN MÃI ===
    public function promotions(Request $r)
    {
        try {
            // Auto-update promotion TrangThai based on dates (same logic as PromotionController)
            $now = now();

            // Update expired promotions to TrangThai = 3
            KhuyenMai::where('NgayKetThuc', '<', $now)
                ->where('TrangThai', '!=', 3)
                ->where('TrangThai', '!=', 0) // Don't update if manually paused
                ->update(['TrangThai' => 3]);

            // Update upcoming promotions to TrangThai = 2
            KhuyenMai::where('NgayBatDau', '>', $now)
                ->where('NgayKetThuc', '>=', $now)
                ->where(function ($q) {
                    $q->whereNull('TrangThai')
                        ->orWhere('TrangThai', 1)
                        ->orWhere('TrangThai', 2);
                })
                ->where('TrangThai', '!=', 0)
                ->update(['TrangThai' => 2]);

            // Update active promotions to TrangThai = 1
            KhuyenMai::where('NgayBatDau', '<=', $now)
                ->where('NgayKetThuc', '>=', $now)
                ->where('TrangThai', 2)
                ->update(['TrangThai' => 1]);

            $query = KhuyenMai::with(['nhanvien', 'sanphams.loai']);

            // Search by code or name
            if ($r->filled('q')) {
                $q = $r->q;
                $query->where(function ($qq) use ($q) {
                    $qq->where('MaKhuyenMai', 'like', "%{$q}%")
                        ->orWhere('TenChuongTrinh', 'like', "%{$q}%");
                });
            }

            // Status filter: active, upcoming, expired, paused
            if ($r->filled('status')) {
                $status = $r->status;
                $now = now();
                switch ($status) {
                    case 'active':
                        $query->where('TrangThai', 1)
                            ->where('NgayBatDau', '<=', $now)
                            ->where('NgayKetThuc', '>=', $now);
                        break;
                    case 'upcoming':
                        // Sắp diễn ra: TrangThai = 2 hoặc NgayBatDau > now
                        $query->where(function ($q) use ($now) {
                            $q->where('TrangThai', 2)
                                ->orWhere(function ($q2) use ($now) {
                                    $q2->where('TrangThai', 1)
                                        ->where('NgayBatDau', '>', $now);
                                });
                        });
                        break;
                    case 'expired':
                        // Đã kết thúc: chỉ lấy TrangThai = 3, không lấy paused (0)
                        $query->where('TrangThai', 3);
                        break;
                    case 'paused':
                        $query->where('TrangThai', 0);
                        break;
                }
            }

            // Discount range
            if ($r->filled('discount_min')) {
                $query->where('PhanTramGiamGia', '>=', $r->discount_min);
            }
            if ($r->filled('discount_max')) {
                $query->where('PhanTramGiamGia', '<=', $r->discount_max);
            }

            // Sorting
            $sort = $r->get('sort', 'latest');
            switch ($sort) {
                case 'id_desc':
                case 'latest':
                    $query->orderBy('KhuyenMaiID', 'desc');
                    break;
                case 'id_asc':
                    $query->orderBy('KhuyenMaiID', 'asc');
                    break;
                case 'oldest':
                    $query->orderBy('NgayBatDau', 'asc');
                    break;
                case 'discount_desc':
                    $query->orderBy('PhanTramGiamGia', 'desc');
                    break;
                case 'discount_asc':
                    $query->orderBy('PhanTramGiamGia', 'asc');
                    break;
                case 'name_asc':
                    $query->orderBy('TenChuongTrinh', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('TenChuongTrinh', 'desc');
                    break;
                default:
                    // default: newest first
                    $query->orderBy('KhuyenMaiID', 'desc');
            }

            // Pagination
            $perPage = intval($r->get('per_page', 15));
            $promotions = $query->paginate($perPage)->appends($r->query());

            // Add calculated status to each promotion based on dates
            $now = now();
            $promotions->getCollection()->transform(function ($promo) use ($now) {
                $start = $promo->NgayBatDau ? \Carbon\Carbon::parse($promo->NgayBatDau) : null;
                $end = $promo->NgayKetThuc ? \Carbon\Carbon::parse($promo->NgayKetThuc) : null;
                $dbStatus = (int) ($promo->TrangThai ?? 1);

                // Calculate display status
                if ($dbStatus == 0) {
                    $promo->calculatedStatus = 'paused';
                } elseif ($end && $end->lt($now)) {
                    $promo->calculatedStatus = 'expired';
                } elseif ($start && $start->gt($now)) {
                    $promo->calculatedStatus = 'upcoming';
                } else {
                    $promo->calculatedStatus = 'active';
                }

                return $promo;
            });

            return $this->success('Danh sách khuyến mãi', $promotions);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách khuyến mãi');
        }
    }

    public function showPromotion($id)
    {
        try {
            // Load applied products and their category for detailed view
            $promotion = KhuyenMai::with(['nhanvien', 'sanphams.loai'])->findOrFail($id);
            return $this->success('Chi tiết khuyến mãi', $promotion);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy khuyến mãi', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải thông tin khuyến mãi');
        }
    }

    public function storePromotion(Request $r)
    {
        try {
            $r->validate(['TenKM' => 'required|string|max:255']);
            $p = KhuyenMai::create($r->only('TenKM', 'MoTa', 'TyLeGiam', 'NgayBD', 'NgayKT'));
            return $this->success('Đã thêm khuyến mãi', $p, 201);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể thêm khuyến mãi');
        }
    }

    public function updatePromotion(Request $r, $id)
    {
        try {
            $p = KhuyenMai::findOrFail($id);
            $p->update($r->only('TenKM', 'MoTa', 'TyLeGiam', 'NgayBD', 'NgayKT'));
            return $this->success('Cập nhật khuyến mãi thành công', $p);
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy khuyến mãi', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể cập nhật khuyến mãi');
        }
    }

    public function deletePromotion($id)
    {
        try {
            $promotion = KhuyenMai::with('sanphams')->findOrFail($id);

            $now = now();
            $started = $promotion->NgayBatDau ? \Carbon\Carbon::parse($promotion->NgayBatDau) : null;
            $ended = $promotion->NgayKetThuc ? \Carbon\Carbon::parse($promotion->NgayKetThuc) : null;
            $isActive = ($promotion->TrangThai == 1) && $started && $ended && $started->lte($now) && $ended->gte($now);

            // Prevent deleting any promotion that is currently active
            if ($isActive) {
                return $this->error('Chương trình khuyến mãi đang diễn ra, không thể xóa', 422);
            }

            KhuyenMai::destroy($id);
            return $this->success('Đã xóa khuyến mãi');
        } catch (ModelNotFoundException $e) {
            return $this->error('Không tìm thấy khuyến mãi', 404);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể xóa khuyến mãi');
        }
    }

    // === ⭐ ĐÁNH GIÁ ===
    public function reviews()
    {
        try {
            $perPage = (int) request()->get('per_page', 15);
            $page = (int) request()->get('page', 1);
            $search = trim((string) request()->get('search', ''));
            $status = request()->get('status', ''); // 'approved'|'pending'|
            $rating = request()->get('rating', '');
            $productId = request()->get('product_id', '');
            $categoryId = request()->get('category_id', '');

            $query = DanhGia::with(['product', 'khachhang']);

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('BinhLuan', 'like', "%{$search}%")
                        ->orWhere('SoSao', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($qp) use ($search) {
                            $qp->where('Ten', 'like', "%{$search}%")
                                ->orWhere('MaDV_SP', 'like', "%{$search}%");
                        })
                        ->orWhereHas('khachhang', function ($kh) use ($search) {
                            $kh->where('HoTen', 'like', "%{$search}%");
                        });
                });
            }

            if ($status !== '') {
                if ($status === 'approved') {
                    $query->where('TrangThaiDuyet', 1);
                } elseif ($status === 'pending') {
                    $query->where('TrangThaiDuyet', 0);
                }
            }

            if ($rating !== '') {
                $query->where('SoSao', intval($rating));
            }

            if ($productId !== '') {
                $query->where('DV_SPID', intval($productId));
            }

            if ($categoryId !== '') {
                $query->whereHas('product', function ($qp) use ($categoryId) {
                    $qp->where('LoaiDV_SPID', intval($categoryId));
                });
            }

            $p = $query->orderByDesc('DanhGiaID')->paginate($perPage, ['*'], 'page', $page);

            $items = $p->items();
            $items = array_map(function ($it) {
                return [
                    'DanhGiaID' => $it->DanhGiaID,
                    'DV_SPID' => $it->DV_SPID,
                    'ProductName' => optional($it->product)->Ten ?? null,
                    'MaDV_SP' => optional($it->product)->MaDV_SP ?? null,
                    'KhachHangName' => optional($it->khachhang)->HoTen ?? null,
                    'SoSao' => $it->SoSao,
                    'BinhLuan' => $it->BinhLuan,
                    'NgayDanhGia' => $it->NgayDanhGia,
                    'TrangThaiDuyet' => $it->TrangThaiDuyet
                ];
            }, $items);

            return response()->json([
                'success' => true,
                'data' => $items,
                'pagination' => [
                    'current_page' => $p->currentPage(),
                    'last_page' => $p->lastPage(),
                    'per_page' => $p->perPage(),
                    'total' => $p->total(),
                    'from' => $p->firstItem(),
                    'to' => $p->lastItem()
                ]
            ]);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách đánh giá');
        }
    }

    public function deleteReview($id)
    {
        try {
            DanhGia::destroy($id);
            return $this->success('Đã xóa đánh giá');
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể xóa đánh giá');
        }
    }

    public function approveReview($id)
    {
        try {
            $r = DanhGia::findOrFail($id);
            $r->TrangThaiDuyet = 1;
            $r->save();
            return $this->success('Đã duyệt đánh giá', $r);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể duyệt đánh giá');
        }
    }

    // === 📊 BÁO CÁO ===
    public function reports()
    {
        try {
            $data = [
                'tong_doanh_thu' => ThanhToan::sum('SoTienTT'),
                'tong_don_hang' => DonHang::count(),
                'tong_khach_hang' => KhachHang::count(),
                'san_pham_con_lai' => DichVuSanPham::sum('SoLuongTon')
            ];
            return $this->success('Báo cáo tổng hợp', $data);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tạo báo cáo');
        }
    }

    // 🔹 TỒN KHO
    public function inventories(Request $request)
    {
        // Support pagination and optional search
        // Debug log incoming params to help diagnose filtering issues
        Log::debug('AdminAPIController::inventories request', $request->all());
        $perPage = (int) $request->get('per_page', 15);
        $page = (int) $request->get('page', 1);
        $search = $request->get('search', '');

        // Query products and include tonkho via relation so we can show products
        // even when no TonKho record exists (default SoLuongTon => 0)
        $query = \App\Models\DichVuSanPham::with(['loai', 'tonkho']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('Ten', 'like', "%{$search}%")
                    ->orWhere('MaDV_SP', 'like', "%{$search}%");
            });
        }

        // Filter by category id on products table (LoaiDV_SPID)
        $categoryId = $request->get('category_id');
        if ($categoryId) {
            $query->where('LoaiDV_SPID', $categoryId);
        }

        // Support filtering by stock levels using the related tonkho value
        $stockFilter = $request->get('stock_filter');
        if ($stockFilter) {
            switch ($stockFilter) {
                case 'zero':
                    $query->whereHas('tonkho', function ($q) {
                        $q->where('SoLuongTon', 0);
                    });
                    // also include products that have no tonkho record => treat as zero
                    $query->orWhereDoesntHave('tonkho');
                    break;
                case 'low':
                    $query->whereHas('tonkho', function ($q) {
                        $q->whereBetween('SoLuongTon', [1, 5]);
                    });
                    break;
                case 'medium':
                    $query->whereHas('tonkho', function ($q) {
                        $q->whereBetween('SoLuongTon', [6, 10]);
                    });
                    break;
                case 'high':
                    $query->whereHas('tonkho', function ($q) {
                        $q->where('SoLuongTon', '>', 10);
                    });
                    break;
            }
        }

        // Default sort: DV_SPID ascending (low to high)
        $p = $query->orderBy('DV_SPID', 'asc')->paginate($perPage, ['*'], 'page', $page);

        $items = $p->items();
        $items = array_map(function ($it) {
            return [
                'DV_SPID' => $it->DV_SPID,
                'Ten' => $it->Ten ?? null,
                'TenLoai' => optional($it->loai)->TenLoai ?? null,
                'LoaiHinh' => $it->LoaiHinh ?? null,
                'SoLuongTon' => optional($it->tonkho)->SoLuongTon ?? 0
            ];
        }, $items);

        return response()->json([
            'success' => true,
            'data' => $items,
            'pagination' => [
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'per_page' => $p->perPage(),
                'total' => $p->total(),
                'from' => $p->firstItem(),
                'to' => $p->lastItem()
            ]
        ]);
    }

    public function updateInventory(Request $r, $id)
    {
        // $id is DV_SPID (product id). Update or create TonKho record.
        $validated = $r->validate([
            'SoLuongTon' => 'required|integer|min:0'
        ]);

        // Prevent updating inventory for service-type items (LoaiHinh == 1)
        // EXCEPT for vaccine services (category name contains vaccine keywords)
        $product = \App\Models\DichVuSanPham::with('loai')->find($id);
        if ($product && isset($product->LoaiHinh) && intval($product->LoaiHinh) === 1) {
            // Check if this is a vaccine service
            $categoryName = strtolower($product->loai->TenLoai ?? '');
            $isVaccine = str_contains($categoryName, 'vaccine') ||
                str_contains($categoryName, 'vắc xin') ||
                str_contains($categoryName, 'tiêm') ||
                str_contains($categoryName, 'tiem');

            if (!$isVaccine) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể thay đổi tồn kho cho mục loại Dịch vụ.'
                ], 400);
            }
        }

        $tonkho = \App\Models\TonKho::where('DV_SPID', $id)->first();
        if (!$tonkho) {
            // create new tonkho record if not exists
            $tonkho = new \App\Models\TonKho();
            $tonkho->DV_SPID = $id;
        }

        $tonkho->SoLuongTon = $validated['SoLuongTon'];
        $tonkho->save();

        return response()->json([
            'success' => true,
            'msg' => 'Đã cập nhật tồn kho',
            'data' => [
                'DV_SPID' => $tonkho->DV_SPID,
                'SoLuongTon' => $tonkho->SoLuongTon
            ]
        ]);
    }

    // === 💰 CHI PHÍ ===
    public function expenses(Request $request)
    {
        try {
            $perPage = (int) $request->get('per_page', 15);
            $page = (int) $request->get('page', 1);
            $search = $request->get('search', '');
            $type = $request->get('type', '');
            $dateFrom = $request->get('date_from', '');
            $dateTo = $request->get('date_to', '');

            $query = \App\Models\ChiPhi::with('nhanvien');

            // Filter by type
            if ($type) {
                $query->where('LoaiChiPhi', $type);
            }

            // Filter by date range
            if ($dateFrom) {
                $query->whereDate('NgayChiPhi', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('NgayChiPhi', '<=', $dateTo);
            }

            // Search by name
            if ($search) {
                $query->where('TenChiPhi', 'like', '%' . $search . '%');
            }

            $p = $query->orderBy('NgayChiPhi', 'desc')->paginate($perPage, ['*'], 'page', $page);

            // Calculate total expense for current filtered results
            $totalExpense = $query->sum('SoTien');

            $items = $p->items();
            $items = array_map(function ($it) {
                return [
                    'ChiPhiID' => $it->ChiPhiID,
                    'LoaiChiPhi' => $it->LoaiChiPhi,
                    'TenChiPhi' => $it->TenChiPhi,
                    'SoTien' => $it->SoTien,
                    'NgayChiPhi' => $it->NgayChiPhi,
                    'MoTa' => $it->MoTa,
                    'NguoiThucHien' => $it->NguoiThucHien,
                    'FileDinhKem' => $it->FileDinhKem,
                    'NhanVienID' => $it->NhanVienID,
                    'NhanVienHoTen' => optional($it->nhanvien)->HoTen ?? null
                ];
            }, $items);

            return response()->json([
                'success' => true,
                'data' => $items,
                'total_expense' => $totalExpense,
                'pagination' => [
                    'current_page' => $p->currentPage(),
                    'last_page' => $p->lastPage(),
                    'per_page' => $p->perPage(),
                    'total' => $p->total(),
                    'from' => $p->firstItem(),
                    'to' => $p->lastItem()
                ]
            ]);
        } catch (\Throwable $e) {
            Log::error($e);
            return $this->error('Không thể tải danh sách chi phí');
        }
    }
}
