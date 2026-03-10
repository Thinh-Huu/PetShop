<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KhuyenMai;
use Carbon\Carbon;
use App\Models\DichVuSanPham;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PromotionController extends Controller
{
    public function index(Request $request) 
    {
        // Auto-update promotion statuses based on dates
        $now = Carbon::now();
        
        // Update expired promotions (NgayKetThuc < now) to status 3 (Đã kết thúc)
        KhuyenMai::where('NgayKetThuc', '<', $now)
            ->where('TrangThai', '!=', 3) // Only update if not already marked as expired
            ->where('TrangThai', '!=', 0) // Don't update if manually paused
            ->update(['TrangThai' => 3]);
        
        // Update upcoming promotions (NgayBatDau > now) to status 2 (Sắp diễn ra)
        // Only if not already expired, paused, or active
        KhuyenMai::where('NgayBatDau', '>', $now)
            ->where('NgayKetThuc', '>=', $now) // Make sure not expired
            ->where(function($q) {
                $q->whereNull('TrangThai')
                  ->orWhere('TrangThai', 1) // Update from active to upcoming if start date not reached
                  ->orWhere('TrangThai', 2); // Keep as upcoming if already set
            })
            ->where('TrangThai', '!=', 0) // Don't update if manually paused
            ->update(['TrangThai' => 2]);
        
        // Update active promotions (NgayBatDau <= now <= NgayKetThuc) to status 1 (Đang hoạt động)
        // Only if currently set as upcoming (2) and now in active period
        KhuyenMai::where('NgayBatDau', '<=', $now)
            ->where('NgayKetThuc', '>=', $now)
            ->where('TrangThai', 2) // Only update from upcoming to active
            ->update(['TrangThai' => 1]);

        $query = KhuyenMai::with(['nhanvien', 'sanphams']);

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('MaKhuyenMai', 'like', "%{$search}%")
                  ->orWhere('TenChuongTrinh', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $status = $request->status;
            $now = now();
            
            switch($status) {
                case 'active':
                    $query->where('TrangThai', 1)
                          ->where('NgayBatDau', '<=', $now)
                          ->where('NgayKetThuc', '>=', $now);
                    break;
                case 'upcoming':
                    $query->where(function($q) use ($now) {
                        $q->where('TrangThai', 2) // Sắp diễn ra
                          ->orWhere(function($q2) use ($now) {
                              $q2->where('TrangThai', 1)
                                 ->where('NgayBatDau', '>', $now);
                          });
                    });
                    break;
                case 'expired':
                    $query->where('TrangThai', 3); // Đã kết thúc
                    break;
                case 'paused':
                    $query->where('TrangThai', 0); // Tạm dừng
                    break;
            }
        }

        // Lọc theo phần trăm giảm giá
        if ($request->filled('discount_min')) {
            $query->where('PhanTramGiamGia', '>=', $request->discount_min);
        }
        if ($request->filled('discount_max')) {
            $query->where('PhanTramGiamGia', '<=', $request->discount_max);
        }

        // Sắp xếp
        $sort = $request->get('sort', 'latest');
        switch($sort) {
            // Accept explicit id-based sort values sent by client
            case 'id_asc':
            case 'oldest':
                $query->orderBy('KhuyenMaiID', 'asc');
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
            case 'id_desc':
            default:
                $query->orderBy('KhuyenMaiID', 'desc');
        }

        $promotions = $query->paginate(15);

        // Collect promotions that have passed their application period (expired)
        // Show all expired promotions (NgayKetThuc < now) except those manually paused (TrangThai == 0)
        // Include those already marked as 'Đã kết thúc' (TrangThai == 3) to show in warning modal
        $expiredPromotions = KhuyenMai::where('NgayKetThuc', '<', now())
            ->where('TrangThai', '!=', 0) // Exclude manually paused promotions
            ->orderBy('NgayKetThuc', 'desc')
            ->get();

        // Nếu là AJAX request, trả về JSON
        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.promotions.partials.list', compact('promotions'))->render(),
                'pagination' => $promotions->links('pagination::bootstrap-5')->toHtml()
            ]);
        }

        return view('admin.promotions.index', compact('promotions', 'expiredPromotions'));
    }

    public function create() 
    { 
        // Only show products that are not applied in any promotion yet
        $products = DichVuSanPham::whereNotIn('DV_SPID', function($q) {
            $q->select('DV_SPID')->from('apdungkhuyenmai');
        })->get();
        $nhanviens = NhanVien::all();
        return view('admin.promotions.create', compact('products', 'nhanviens')); 
    }

    public function show($id)
    {
        $promotion = KhuyenMai::with(['nhanvien', 'sanphams'])->findOrFail($id);
        
        // If it's an API request, return JSON
        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $promotion
            ]);
        }
        
        // Otherwise return view
        return view('admin.promotions.show', compact('promotion'));
    }

    public function store(Request $req) 
    {
        $req->validate([
            'MaKhuyenMai' => 'required|unique:khuyenmai,MaKhuyenMai',
            'TenChuongTrinh' => 'required',
            'PhanTramGiamGia' => 'required|integer|min:5|max:100',
            'NgayBatDau' => 'required|date',
            'NgayKetThuc' => 'required|date|after:NgayBatDau',
            'products' => 'array',
            'products.*' => 'exists:dichvu_sanpham,DV_SPID'
        ]);
        
        // Check if any product is already in another promotion
        if($req->has('products')) {
            $conflictProducts = DB::table('apdungkhuyenmai')
                ->whereIn('DV_SPID', $req->products)
                ->pluck('DV_SPID')
                ->toArray();
            
            if(count($conflictProducts) > 0) {
                $productNames = DichVuSanPham::whereIn('DV_SPID', $conflictProducts)->pluck('Ten')->toArray();
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['products' => 'Các sản phẩm sau đã được áp dụng khuyến mãi khác: ' . implode(', ', $productNames)]);
            }
        }
        
        $promotion = KhuyenMai::create($req->only(['MaKhuyenMai', 'TenChuongTrinh', 'PhanTramGiamGia', 'NgayBatDau', 'NgayKetThuc', 'TrangThai', 'NhanVienID']));
        
        // Attach selected products
        if($req->has('products')) {
            $promotion->sanphams()->attach($req->products);
        }

        // Do not auto-sync statuses here.
        
        return redirect()->route('admin.promotions.index')->with('success', 'Thêm khuyến mãi thành công');
    }

    public function edit($id)
    {
        $promotion = KhuyenMai::with('sanphams')->findOrFail($id);
        // For edit: include products that are not applied in other promotions,
        // but keep products already applied to this promotion available (so they stay checked)
        $products = DichVuSanPham::whereNotIn('DV_SPID', function($q) use ($id) {
            $q->select('DV_SPID')->from('apdungkhuyenmai')->where('KhuyenMaiID', '!=', $id);
        })->get();
        $nhanviens = NhanVien::all();
        return view('admin.promotions.edit', compact('promotion', 'products', 'nhanviens'));
    }

    public function update(Request $req, $id)
    {
        $promotion = KhuyenMai::findOrFail($id);
        
        $req->validate([
            'MaKhuyenMai' => 'required|unique:khuyenmai,MaKhuyenMai,' . $id . ',KhuyenMaiID',
            'TenChuongTrinh' => 'required',
            'PhanTramGiamGia' => 'required|integer|min:5|max:100',
            'NgayBatDau' => 'required|date',
            'NgayKetThuc' => 'required|date|after:NgayBatDau',
            'products' => 'array',
            'products.*' => 'exists:dichvu_sanpham,DV_SPID'
        ]);
        
        // Check if any product is already in another promotion (excluding current promotion)
        if($req->has('products')) {
            $conflictProducts = DB::table('apdungkhuyenmai')
                ->whereIn('DV_SPID', $req->products)
                ->where('KhuyenMaiID', '!=', $id)
                ->pluck('DV_SPID')
                ->toArray();
            
            if(count($conflictProducts) > 0) {
                $productNames = DichVuSanPham::whereIn('DV_SPID', $conflictProducts)->pluck('Ten')->toArray();
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['products' => 'Các sản phẩm sau đã được áp dụng khuyến mãi khác: ' . implode(', ', $productNames)]);
            }
        }
        
        $updateData = $req->only(['MaKhuyenMai', 'TenChuongTrinh', 'PhanTramGiamGia', 'NgayBatDau', 'NgayKetThuc', 'TrangThai', 'NhanVienID']);
        
        // Auto-update status based on dates if status is not manually set to 0 (Tạm dừng)
        $now = Carbon::now();
        $ngayBatDau = Carbon::parse($updateData['NgayBatDau']);
        $ngayKetThuc = Carbon::parse($updateData['NgayKetThuc']);
        
        // Only auto-update if status is not manually set to 0 (Tạm dừng)
        if ($updateData['TrangThai'] != 0) {
            if ($ngayKetThuc->lt($now)) {
                // Đã kết thúc
                $updateData['TrangThai'] = 3;
            } elseif ($ngayBatDau->gt($now)) {
                // Sắp diễn ra
                $updateData['TrangThai'] = 2;
            } else {
                // Đang hoạt động
                $updateData['TrangThai'] = 1;
            }
        }
        
        $promotion->update($updateData);
        
        // Sync products
        if($req->has('products')) {
            $promotion->sanphams()->sync($req->products);
        } else {
            $promotion->sanphams()->detach();
        }
        
        return redirect()->route('admin.promotions.index')->with('success', 'Cập nhật khuyến mãi thành công');
    }

    public function destroy($id) 
    {
        $promotion = KhuyenMai::with('sanphams')->findOrFail($id);

        // Determine if promotion is currently active
        $now = Carbon::now();
        $started = $promotion->NgayBatDau ? Carbon::parse($promotion->NgayBatDau) : null;
        $ended = $promotion->NgayKetThuc ? Carbon::parse($promotion->NgayKetThuc) : null;
        $isActive = ($promotion->TrangThai == 1) && $started && $ended && $started->lte($now) && $ended->gte($now);

        // Prevent deleting any promotion that is currently active
        if ($isActive) {
            return redirect()->route('admin.promotions.index')
                ->with('error', 'Chương trình khuyến mãi đang diễn ra, không thể xóa.');
        }

        KhuyenMai::destroy($id);
        return redirect()->route('admin.promotions.index')->with('success', 'Đã xóa khuyến mãi');
    }

    /**
     * Sync promotion TrangThai based on current date range.
     * If now between NgayBatDau and NgayKetThuc -> TrangThai = 1 (Đang diễn ra)
     * Otherwise -> TrangThai = 0 (Tạm dừng)
     */
}