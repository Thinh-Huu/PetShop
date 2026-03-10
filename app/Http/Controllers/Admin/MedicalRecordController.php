<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BenhAn;
use App\Models\ChuanDoan;
use App\Models\DonThuoc;
use App\Models\KetQuaXetNghiem;
use App\Models\LichTaiKham;
use App\Models\ThuCung;
use App\Models\NhanVien;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class MedicalRecordController extends Controller
{
    // Hiển thị danh sách tất cả bệnh án
    public function index(Request $request)
    {
        $query = BenhAn::with(['thucung.khachhang', 'nhanvien']);

        // Tìm kiếm theo tên thú cưng
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('thucung', function($q) use ($search) {
                $q->where('TenThuCung', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('TrangThai', $request->status);
        }

        // Lọc theo ngày khám
        if ($request->filled('date_from')) {
            $query->whereDate('NgayKham', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('NgayKham', '<=', $request->date_to);
        }

        $benhans = $query->orderBy('NgayKham', 'desc')->paginate(15);

        return view('admin.medical-records.index', compact('benhans'));
    }

    // Hiển thị chi tiết bệnh án
    public function show($id)
    {
        $benhan = BenhAn::with([
            'thucung.khachhang.taikhoan',  // Load thêm taikhoan để lấy SĐT và Email
            'thucung.giongloai',
            'nhanvien',
            'chuandoan',
            'donthuoc',
            'ketquaxetnghiem',
            'lichtaikham'
        ])->findOrFail($id);

        return view('admin.medical-records.show', compact('benhan'));
    }

    // Form tạo bệnh án mới
    public function create(Request $request)
    {
        $thucung_id = $request->get('thucung_id');
        $thucung = null;
        
        if ($thucung_id) {
            $thucung = ThuCung::with(['khachhang', 'giongloai'])->findOrFail($thucung_id);
        }

        $thucungs = ThuCung::with('khachhang')->orderBy('TenThuCung')->get();
        
        // Lấy thông tin bác sĩ hiện tại nếu user đang login là bác sĩ
        $currentDoctor = null;
        $isDoctor = false;
        if (Auth::user()->phanquyen?->VaiTroID == 2) { // Bác sĩ
            $currentDoctor = Auth::user()->nhanvien;
            $isDoctor = true;
        }
        
        // Chỉ lấy nhân viên có vai trò là "Bác sĩ"
        $nhanviens = NhanVien::whereHas('taikhoan.vaitros', function($query) {
            $query->where('TenVaiTro', 'Bác sĩ');
        })->orderBy('HoTen')->get();

        return view('admin.medical-records.create', compact('thucung', 'thucungs', 'nhanviens', 'currentDoctor', 'isDoctor'));
    }

    // Lưu bệnh án mới
    public function store(Request $request)
    {
        $request->validate([
            'ThuCungID' => 'required|exists:ThuCung,ThuCungID',
            'NhanVienID' => 'nullable|exists:NhanVien,NhanVienID',
            'NgayKham' => 'required|date',
            'TrieuChung' => 'nullable|string',
            'ChanDoanSoBo' => 'nullable|string',
            'GhiChu' => 'nullable|string',
            'TrangThai' => 'required|in:Đang điều trị,Đã khỏi,Cần theo dõi,Tái khám'
        ]);

    $data = $request->all();
        
        // Nếu là bác sĩ, tự động gán NhanVienID của bác sĩ đó
        if (Auth::user()->phanquyen?->VaiTroID == 2 && Auth::user()->nhanvien) {
            $data['NhanVienID'] = Auth::user()->nhanvien->NhanVienID;
        }

        // If the database table does not include GhiChu, remove it from payload to avoid SQL errors
        if (!Schema::hasColumn('benh_an', 'GhiChu')) {
            unset($data['GhiChu']);
        }

        $benhan = BenhAn::create($data);

        return redirect()->route('admin.medical-records.show', $benhan->BenhAnID)
            ->with('success', 'Tạo bệnh án thành công!');
    }

    // Form chỉnh sửa bệnh án
    public function edit($id)
    {
        $benhan = BenhAn::with('thucung')->findOrFail($id);
        
        // Chỉ lấy nhân viên có vai trò là "Bác sĩ"
        $nhanviens = NhanVien::whereHas('taikhoan.vaitros', function($query) {
            $query->where('TenVaiTro', 'Bác sĩ');
        })->orderBy('HoTen')->get();

        return view('admin.medical-records.edit', compact('benhan', 'nhanviens'));
    }

    // Cập nhật bệnh án
    public function update(Request $request, $id)
    {
        $request->validate([
            'NhanVienID' => 'nullable|exists:NhanVien,NhanVienID',
            'NgayKham' => 'required|date',
            'TrieuChung' => 'nullable|string',
            'ChanDoanSoBo' => 'nullable|string',
            'GhiChu' => 'nullable|string',
            'TrangThai' => 'required|in:Đang điều trị,Đã khỏi,Cần theo dõi,Tái khám'
        ]);

        $benhan = BenhAn::findOrFail($id);
        $updateData = $request->all();
        if (!Schema::hasColumn('benh_an', 'GhiChu')) {
            unset($updateData['GhiChu']);
        }
        $benhan->update($updateData);

        return redirect()->route('admin.medical-records.show', $id)
            ->with('success', 'Cập nhật bệnh án thành công!');
    }

    // Xóa bệnh án
    public function destroy($id)
    {
        $benhan = BenhAn::findOrFail($id);
        $benhan->delete();

        return redirect()->route('admin.medical-records.index')
            ->with('success', 'Xóa bệnh án thành công!');
    }

    // Thêm chuẩn đoán
    public function storeDiagnosis(Request $request, $benhAnId)
    {
        $request->validate([
            'TenBenh' => 'required|string|max:255',
            'MoTa' => 'nullable|string',
            'MucDoNghiemTrong' => 'required|in:Nhẹ,Trung bình,Nặng,Nguy kịch',
            'NgayChuanDoan' => 'required|date'
        ]);

        ChuanDoan::create([
            'BenhAnID' => $benhAnId,
            'TenBenh' => $request->TenBenh,
            'MoTa' => $request->MoTa,
            'MucDoNghiemTrong' => $request->MucDoNghiemTrong,
            'NgayChuanDoan' => $request->NgayChuanDoan
        ]);

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Thêm chuẩn đoán thành công!');
    }

    // Xóa chuẩn đoán
    public function destroyDiagnosis($id)
    {
        $chuandoan = ChuanDoan::findOrFail($id);
        $benhAnId = $chuandoan->BenhAnID;
        $chuandoan->delete();

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Xóa chuẩn đoán thành công!');
    }

    // Cập nhật chuẩn đoán
    public function updateDiagnosis(Request $request, $id)
    {
        $request->validate([
            'TenBenh' => 'required|string|max:255',
            'MoTa' => 'nullable|string',
            'MucDoNghiemTrong' => 'required|in:Nhẹ,Trung bình,Nặng,Nguy kịch',
            'NgayChuanDoan' => 'required|date'
        ]);

        $chuandoan = ChuanDoan::findOrFail($id);
        $chuandoan->update([
            'TenBenh' => $request->TenBenh,
            'MoTa' => $request->MoTa,
            'MucDoNghiemTrong' => $request->MucDoNghiemTrong,
            'NgayChuanDoan' => $request->NgayChuanDoan
        ]);

        return redirect()->route('admin.medical-records.show', $chuandoan->BenhAnID)
            ->with('success', 'Cập nhật chuẩn đoán thành công!');
    }

    // Thêm đơn thuốc
    public function storePrescription(Request $request, $benhAnId)
    {
        $request->validate([
            'TenThuoc' => 'required|string|max:255',
            'LieuLuong' => 'required|string|max:255',
            'CachDung' => 'nullable|string',
            'SoLuong' => 'required|integer|min:1',
            'GhiChu' => 'nullable|string'
        ]);

        DonThuoc::create([
            'BenhAnID' => $benhAnId,
            'TenThuoc' => $request->TenThuoc,
            'LieuLuong' => $request->LieuLuong,
            'CachDung' => $request->CachDung,
            'SoLuong' => $request->SoLuong,
            'GhiChu' => $request->GhiChu
        ]);

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Thêm đơn thuốc thành công!');
    }

    // Xóa đơn thuốc
    public function destroyPrescription($id)
    {
        $donthuoc = DonThuoc::findOrFail($id);
        $benhAnId = $donthuoc->BenhAnID;
        $donthuoc->delete();

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Xóa đơn thuốc thành công!');
    }

    // Cập nhật đơn thuốc
    public function updatePrescription(Request $request, $id)
    {
        $request->validate([
            'TenThuoc' => 'required|string|max:255',
            'LieuLuong' => 'required|string|max:255',
            'CachDung' => 'nullable|string',
            'SoLuong' => 'required|integer|min:1',
            'GhiChu' => 'nullable|string'
        ]);

        $donthuoc = DonThuoc::findOrFail($id);
        $donthuoc->update([
            'TenThuoc' => $request->TenThuoc,
            'LieuLuong' => $request->LieuLuong,
            'CachDung' => $request->CachDung,
            'SoLuong' => $request->SoLuong,
            'GhiChu' => $request->GhiChu
        ]);

        return redirect()->route('admin.medical-records.show', $donthuoc->BenhAnID)
            ->with('success', 'Cập nhật đơn thuốc thành công!');
    }

    // Thêm kết quả xét nghiệm
    public function storeTestResult(Request $request, $benhAnId)
    {
        $request->validate([
            'LoaiXetNghiem' => 'required|string|max:255',
            'KetQua' => 'nullable|string',
            'NgayXetNghiem' => 'required|date',
            'FileDinhKem' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $data = [
            'BenhAnID' => $benhAnId,
            'LoaiXetNghiem' => $request->LoaiXetNghiem,
            'KetQua' => $request->KetQua,
            'NgayXetNghiem' => $request->NgayXetNghiem
        ];

        if ($request->hasFile('FileDinhKem')) {
            $file = $request->file('FileDinhKem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('test-results', $filename, 'public');
            $data['FileDinhKem'] = $path;
        }

        KetQuaXetNghiem::create($data);

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Thêm kết quả xét nghiệm thành công!');
    }

    // Xóa kết quả xét nghiệm
    public function destroyTestResult($id)
    {
        $ketqua = KetQuaXetNghiem::findOrFail($id);
        $benhAnId = $ketqua->BenhAnID;

        // Xóa file đính kèm nếu có
        if ($ketqua->FileDinhKem) {
            Storage::disk('public')->delete($ketqua->FileDinhKem);
        }

        $ketqua->delete();

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Xóa kết quả xét nghiệm thành công!');
    }

    // Cập nhật kết quả xét nghiệm
    public function updateTestResult(Request $request, $id)
    {
        $request->validate([
            'LoaiXetNghiem' => 'required|string|max:255',
            'KetQua' => 'nullable|string',
            'NgayXetNghiem' => 'required|date',
            'FileDinhKem' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $ketqua = KetQuaXetNghiem::findOrFail($id);
        $data = [
            'LoaiXetNghiem' => $request->LoaiXetNghiem,
            'KetQua' => $request->KetQua,
            'NgayXetNghiem' => $request->NgayXetNghiem
        ];

        if ($request->hasFile('FileDinhKem')) {
            // delete old file
            if ($ketqua->FileDinhKem) {
                Storage::disk('public')->delete($ketqua->FileDinhKem);
            }
            $file = $request->file('FileDinhKem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('test-results', $filename, 'public');
            $data['FileDinhKem'] = $path;
        }

        $ketqua->update($data);

        return redirect()->route('admin.medical-records.show', $ketqua->BenhAnID)
            ->with('success', 'Cập nhật kết quả xét nghiệm thành công!');
    }

    // Thêm lịch tái khám
    public function storeFollowUp(Request $request, $benhAnId)
    {
        $request->validate([
            'NgayHen' => 'required|date',
            'LyDoTaiKham' => 'nullable|string',
            'TrangThai' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành,Đã hủy',
            'GhiChu' => 'nullable|string'
        ]);

        LichTaiKham::create([
            'BenhAnID' => $benhAnId,
            'NgayHen' => $request->NgayHen,
            'LyDoTaiKham' => $request->LyDoTaiKham,
            'TrangThai' => $request->TrangThai,
            'GhiChu' => $request->GhiChu
        ]);

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Thêm lịch tái khám thành công!');
    }

    // Cập nhật trạng thái lịch tái khám
    public function updateFollowUpStatus(Request $request, $id)
    {
        $request->validate([
            'TrangThai' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành,Đã hủy'
        ]);

        $lichtaikham = LichTaiKham::findOrFail($id);
        $lichtaikham->update(['TrangThai' => $request->TrangThai]);

        return redirect()->route('admin.medical-records.show', $lichtaikham->BenhAnID)
            ->with('success', 'Cập nhật trạng thái thành công!');
    }

    // Xóa lịch tái khám
    public function destroyFollowUp($id)
    {
        $lichtaikham = LichTaiKham::findOrFail($id);
        $benhAnId = $lichtaikham->BenhAnID;
        $lichtaikham->delete();

        return redirect()->route('admin.medical-records.show', $benhAnId)
            ->with('success', 'Xóa lịch tái khám thành công!');
    }

    // Cập nhật lịch tái khám
    public function updateFollowUp(Request $request, $id)
    {
        $request->validate([
            'NgayHen' => 'required|date',
            'LyDoTaiKham' => 'nullable|string',
            'TrangThai' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành,Đã hủy',
            'GhiChu' => 'nullable|string'
        ]);

        $ltk = LichTaiKham::findOrFail($id);
        $ltk->update([
            'NgayHen' => $request->NgayHen,
            'LyDoTaiKham' => $request->LyDoTaiKham,
            'TrangThai' => $request->TrangThai,
            'GhiChu' => $request->GhiChu
        ]);

        return redirect()->route('admin.medical-records.show', $ltk->BenhAnID)
            ->with('success', 'Cập nhật lịch tái khám thành công!');
    }

    // In bệnh án
    public function print($id)
    {
        $benhan = BenhAn::with([
            'thucung.khachhang.taikhoan',  // Load thêm taikhoan để lấy SĐT và Email
            'thucung.giongloai',
            'nhanvien',
            'chuandoan',
            'donthuoc',
            'ketquaxetnghiem',
            'lichtaikham'
        ])->findOrFail($id);

        return view('admin.medical-records.print', compact('benhan'));
    }
}
