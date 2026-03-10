<?php
namespace App\Http\Controllers;

use App\Models\DichVuSanPham;
use App\Models\LoaiDichVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Giữ lại cho fallback và SEO, nhưng dữ liệu chính sẽ load qua API
        $categories = LoaiDichVu::all();
        // Annotate categories with whether they contain products (LoaiHinh = 2)
        // so the frontend can decide whether to open products or services listing.
        $categories->transform(function ($cat) {
            $cat->is_product = DichVuSanPham::where('LoaiDV_SPID', $cat->LoaiDV_SPID)
                ->where('LoaiHinh', 2)
                ->exists();
            return $cat;
        });
        $totalServices = DichVuSanPham::where('LoaiHinh', 1)->count();
        $totalProducts = DichVuSanPham::where('LoaiHinh', 2)->count();
        
        // Không cần load services và products nữa vì sẽ load qua AJAX
        $services = [];
        $products = [];

        return view('home', compact('categories', 'services', 'products', 'totalServices', 'totalProducts'));
    }

    /**
     * Show all services
     */
    public function allServices(Request $request)
    {
        // Only show categories that actually have service items (LoaiHinh = 1)
        $categories = LoaiDichVu::whereExists(function ($q) {
            $q->select(DB::raw(1))
                ->from('dichvu_sanpham')
                ->whereColumn('dichvu_sanpham.LoaiDV_SPID', 'loaidichvu.LoaiDV_SPID')
                ->where('dichvu_sanpham.LoaiHinh', 1);
        })->get();

        return view('services.index', compact('categories'));
    }

    /**
     * Show all products
     */
    public function allProducts(Request $request)
    {
        // Only show categories that actually have product items (LoaiHinh = 2)
        $categories = LoaiDichVu::whereExists(function ($q) {
            $q->select(DB::raw(1))
                ->from('dichvu_sanpham')
                ->whereColumn('dichvu_sanpham.LoaiDV_SPID', 'loaidichvu.LoaiDV_SPID')
                ->where('dichvu_sanpham.LoaiHinh', 2);
        })->get();

        return view('products.index', compact('categories'));
    }

    /**
     * Show service/product detail
     */
    public function showService($id)
    {
        $service = DichVuSanPham::with(['loai', 'tonkho', 'vacxin', 'danhgias'])
            ->findOrFail($id);

        // Approved reviews only
        $approved = $service->danhgias()->where('TrangThaiDuyet', 1)->orderByDesc('NgayDanhGia')->get();

        // Include logged-in customer's own reviews (even if pending) so they see their submission immediately
        $reviews = $approved;
        if (Auth::check()) {
            $kh = \App\Models\KhachHang::where('TaiKhoanID', Auth::id())->first();
            if ($kh) {
                $userReviews = $service->danhgias()->where('KhachHangID', $kh->KhachHangID)->orderByDesc('NgayDanhGia')->get();
                if ($userReviews->count() > 0) {
                    $reviews = $approved->merge($userReviews)->unique('DanhGiaID')->sortByDesc('NgayDanhGia')->values();
                }
            }
        }

        $avg = $service->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
        $service->avg_rating = round($avg ?: 0, 1);
        $service->reviews = $reviews;

        return view('services.show', compact('service'));
    }

    /**
     * Show product detail (same UI as service detail)
     */
    public function showProduct($id)
    {
        $product = DichVuSanPham::with(['loai', 'tonkho', 'vacxin', 'danhgias'])
            ->findOrFail($id);
        
        // Reload tonkho relationship to ensure latest data from database
        $product->load('tonkho');
        if ($product->tonkho) {
            $product->tonkho->refresh();
        }

        // Approved reviews only
        $approved = $product->danhgias()->where('TrangThaiDuyet', 1)->orderByDesc('NgayDanhGia')->get();

        // Include logged-in customer's own reviews (even if pending)
        $reviews = $approved;
        if (Auth::check()) {
            $kh = \App\Models\KhachHang::where('TaiKhoanID', Auth::id())->first();
            if ($kh) {
                $userReviews = $product->danhgias()->where('KhachHangID', $kh->KhachHangID)->orderByDesc('NgayDanhGia')->get();
                if ($userReviews->count() > 0) {
                    $reviews = $approved->merge($userReviews)->unique('DanhGiaID')->sortByDesc('NgayDanhGia')->values();
                }
            }
        }

        $avg = $product->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
        $product->avg_rating = round($avg ?: 0, 1);
        $product->reviews = $reviews;

        return view('products.show', compact('product'));
    }

    /**
     * API: Get home page data
     */
    public function getHomeData(Request $request)
    {
        try {
            // Get limits from request or use defaults
            $serviceLimit = $request->get('service_limit', 6);
            $productLimit = $request->get('product_limit', 6);

            // Get categories
            $categories = LoaiDichVu::select('LoaiDV_SPID', 'TenLoai', 'MoTa')
                ->get();

            // Get featured services (LoaiHinh = 1) ordered by price ASC (lowest first)
            $services = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                ->select('DV_SPID', 'Ten', 'MoTa', 'GiaBan', 'HinhAnhURL', 'LoaiHinh', 'LoaiDV_SPID')
                ->where('LoaiHinh', 1)
                ->orderBy('GiaBan', 'asc')
                ->take($serviceLimit)
                ->get();

            // Get featured products (LoaiHinh = 2) by most purchased
            // aggregate quantities from chitietdonhang, filter to products (LoaiHinh=2)
            $topProductIds = DB::table('chitietdonhang')
                ->join('dichvu_sanpham', 'chitietdonhang.DV_SPID', '=', 'dichvu_sanpham.DV_SPID')
                ->where('dichvu_sanpham.LoaiHinh', 2)
                ->select('chitietdonhang.DV_SPID', DB::raw('SUM(chitietdonhang.SoLuong) as total_sold'))
                ->groupBy('chitietdonhang.DV_SPID')
                ->orderByDesc('total_sold')
                ->take($productLimit)
                ->pluck('DV_SPID')
                ->toArray();

            if (empty($topProductIds)) {
                // Fallback: latest products if no sales data
                $products = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                    ->select('DV_SPID', 'Ten', 'MoTa', 'GiaBan', 'HinhAnhURL', 'LoaiHinh', 'LoaiDV_SPID')
                    ->where('LoaiHinh', 2)
                    ->latest('DV_SPID')
                    ->take($productLimit)
                    ->get();
            } else {
                // Preserve order from $topProductIds
                $products = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                    ->select('DV_SPID', 'Ten', 'MoTa', 'GiaBan', 'HinhAnhURL', 'LoaiHinh', 'LoaiDV_SPID')
                    ->whereIn('DV_SPID', $topProductIds)
                    ->get()
                    ->sortBy(function ($p) use ($topProductIds) {
                        return array_search($p->DV_SPID, $topProductIds);
                    })
                    ->values();
            }

            // Attach average rating and promotion data for items
            foreach ($services as $s) {
                $avg = $s->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
                $s->avg_rating = round($avg ?: 0, 1);
                $s->review_count = (int) $s->danhgias()->where('TrangThaiDuyet', 1)->count();
                
                // Get active promotions
                $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function($q) use ($s) {
                    $q->where('dichvu_sanpham.DV_SPID', $s->DV_SPID);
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

                $s->discount_percent = (int)$discountPercent;
                $s->has_discount = $discountPercent > 0;
                $s->original_price = (int)$s->GiaBan;
                $s->final_price = $discountPercent > 0 
                    ? (int)($s->GiaBan * (1 - $discountPercent / 100)) 
                    : (int)$s->GiaBan;
            }
            foreach ($products as $p) {
                $avg = $p->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
                $p->avg_rating = round($avg ?: 0, 1);
                $p->review_count = (int) $p->danhgias()->where('TrangThaiDuyet', 1)->count();
                
                // Get active promotions
                $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function($q) use ($p) {
                    $q->where('dichvu_sanpham.DV_SPID', $p->DV_SPID);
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

                $p->discount_percent = (int)$discountPercent;
                $p->has_discount = $discountPercent > 0;
                $p->original_price = (int)$p->GiaBan;
                $p->final_price = $discountPercent > 0 
                    ? (int)($p->GiaBan * (1 - $discountPercent / 100)) 
                    : (int)$p->GiaBan;
            }

            // Get statistics
            $stats = [
                'total_services' => DichVuSanPham::where('LoaiHinh', 1)->count(),
                'total_products' => DichVuSanPham::where('LoaiHinh', 2)->count(),
                'total_categories' => $categories->count()
            ];

            return response()->json([
                'success' => true,
                'message' => 'Lay du lieu trang chu thanh cong',
                'data' => [
                    'categories' => $categories,
                    'services' => $services,
                    'products' => $products,
                    'statistics' => $stats
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay du lieu trang chu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get featured services only
     */
    public function getFeaturedServices(Request $request)
    {
        try {
            $limit = $request->get('limit', 6);
            // Return 6 services with lowest price
            $services = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                ->where('LoaiHinh', 1)
                ->orderBy('GiaBan', 'asc')
                ->take($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $services
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get featured products only
     */
    public function getFeaturedProducts(Request $request)
    {
        try {
            $limit = $request->get('limit', 6);
            // Pick top sold products by aggregating quantities in chitietdonhang
            $topProductIds = DB::table('chitietdonhang')
                ->join('dichvu_sanpham', 'chitietdonhang.DV_SPID', '=', 'dichvu_sanpham.DV_SPID')
                ->where('dichvu_sanpham.LoaiHinh', 2)
                ->select('chitietdonhang.DV_SPID', DB::raw('SUM(chitietdonhang.SoLuong) as total_sold'))
                ->groupBy('chitietdonhang.DV_SPID')
                ->orderByDesc('total_sold')
                ->take($limit)
                ->pluck('DV_SPID')
                ->toArray();

            if (empty($topProductIds)) {
                $products = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                    ->where('LoaiHinh', 2)
                    ->latest('DV_SPID')
                    ->take($limit)
                    ->get();
            } else {
                $products = DichVuSanPham::with(['loai:LoaiDV_SPID,TenLoai'])
                    ->whereIn('DV_SPID', $topProductIds)
                    ->get()
                    ->sortBy(function ($p) use ($topProductIds) {
                        return array_search($p->DV_SPID, $topProductIds);
                    })
                    ->values();
            }

            // Attach promotion data for each product
            foreach ($products as $p) {
                $avg = $p->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
                $p->avg_rating = round($avg ?: 0, 1);
                $p->review_count = (int) $p->danhgias()->where('TrangThaiDuyet', 1)->count();
                
                // Get active promotions
                $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function($q) use ($p) {
                    $q->where('dichvu_sanpham.DV_SPID', $p->DV_SPID);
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

                $p->discount_percent = (int)$discountPercent;
                $p->has_discount = $discountPercent > 0;
                $p->original_price = (int)$p->GiaBan;
                $p->final_price = $discountPercent > 0 
                    ? (int)($p->GiaBan * (1 - $discountPercent / 100)) 
                    : (int)$p->GiaBan;
            }

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get statistics for homepage
     */
    public function getStats(Request $request)
    {
        try {
            $stats = [
                'total_services' => DichVuSanPham::where('LoaiHinh', 1)->count(),
                'total_products' => DichVuSanPham::where('LoaiHinh', 2)->count(),
                'total_categories' => LoaiDichVu::count(),
                'total_items' => DichVuSanPham::count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}