<?php
namespace App\Http\Controllers;

use App\Models\LoaiDichVu;
use App\Models\DichVuSanPham;
use App\Helpers\VietnameseHelper;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\KhachHang;

class ServiceController extends Controller
{
    // Danh mục
    public function categories(){
        $cats = LoaiDichVu::all();
        return response()->json($cats);
    }

    // Danh sách dịch vụ theo category hoặc all
    public function index(Request $req){
        $q = DichVuSanPham::query();

        if ($req->has('category')) {
            $q->where('LoaiDV_SPID', $req->category);
        }
        if ($req->has('min_price')) {
            $q->where('GiaBan','>=',$req->min_price);
        }
        if ($req->has('max_price')) {
            $q->where('GiaBan','<=',$req->max_price);
        }
        
        // Search by keyword or 'q' parameter (supports Vietnamese without accents)
        $searchQuery = $req->has('keyword') ? $req->keyword : ($req->has('q') ? $req->q : null);
        if (!empty($searchQuery)) {
            $search = trim($searchQuery);
            $normalizedSearch = VietnameseHelper::normalizeSearchQuery($search);
            
            $q->where(function ($query) use ($search, $normalizedSearch) {
                // Exact match with accents
                $query->where('Ten', 'like', '%' . $search . '%')
                    ->orWhere('MoTa', 'like', '%' . $search . '%');
                
                // Match without accents using MySQL function
                $query->orWhereRaw('LOWER(remove_vietnamese_accents(Ten)) LIKE ?', ['%' . $normalizedSearch . '%'])
                    ->orWhereRaw('LOWER(remove_vietnamese_accents(MoTa)) LIKE ?', ['%' . $normalizedSearch . '%']);
            });
        }

        $items = $q->with('loai')->paginate(12);
        return response()->json($items);
    }

    // Chi tiết dịch vụ
    public function show($id){
        $item = DichVuSanPham::with(['loai','danhgias'])->find($id);
        if (!$item) return response()->json(['message'=>'Không tìm thấy'],404);

        // approved reviews
        $approved = $item->danhgias()->where('TrangThaiDuyet',1)->orderByDesc('NgayDanhGia')->get();

        // If user is logged in, include their pending review(s) (not yet approved) so they see their submission immediately
        $reviews = $approved;
        if (Auth::check()) {
            $kh = KhachHang::where('TaiKhoanID', Auth::id())->first();
            if ($kh) {
                // Only get pending reviews (TrangThaiDuyet = 0) for this user
                $userPendingReviews = $item->danhgias()
                    ->where('KhachHangID', $kh->KhachHangID)
                    ->where('TrangThaiDuyet', 0)
                    ->orderByDesc('NgayDanhGia')
                    ->get();
                if ($userPendingReviews->count() > 0) {
                    $reviews = $approved->merge($userPendingReviews)->unique('DanhGiaID')->sortByDesc('NgayDanhGia')->values();
                }
            }
        }

        // compute average rating based on approved reviews only
        $avg = $item->danhgias()->where('TrangThaiDuyet',1)->avg('SoSao');
        $item->avg_rating = round($avg ?: 0,1);
        // attach reviews collection
        $item->reviews = $reviews;

        return response()->json($item);
    }

    // Tìm kiếm (redirect sang index với params)
    public function search(Request $req){
        return $this->index($req);
    }
}