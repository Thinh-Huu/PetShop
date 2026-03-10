<?php

namespace App\Http\Controllers;

use App\Models\DichVuSanPham;
use App\Models\LoaiDichVu;
use App\Helpers\VietnameseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ServiceProductController extends Controller
{
    /**
     * Get all services and products
     */
    public function index(Request $request)
    {
        try {
            $query = DichVuSanPham::with('loai');

            // Filter by type (1=Service, 2=Product)
            if ($request->has('LoaiHinh')) {
                $query->where('LoaiHinh', $request->LoaiHinh);
            }

            // Filter by category - support both mobile (category_id) and web (LoaiDV_SPID)
            if ($request->has('category_id') || $request->has('LoaiDV_SPID')) {
                $categoryId = $request->category_id ?? $request->LoaiDV_SPID;
                $query->where('LoaiDV_SPID', $categoryId);
            }

            // Search by name or description (supports Vietnamese without accents)
            if ($request->has('search') && !empty($request->search)) {
                $search = trim($request->search);
                $normalizedSearch = VietnameseHelper::normalizeSearchQuery($search);

                $query->where(function ($q) use ($search, $normalizedSearch) {
                    // Exact match with accents (if user typed with accents)
                    $q->where('Ten', 'like', '%' . $search . '%')
                        ->orWhere('MoTa', 'like', '%' . $search . '%');
                    
                    // Match without accents using MySQL function
                    // Always search without accents to support both typed and untyped queries
                    $q->orWhereRaw('LOWER(remove_vietnamese_accents(Ten)) LIKE ?', ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw('LOWER(remove_vietnamese_accents(MoTa)) LIKE ?', ['%' . $normalizedSearch . '%']);
                });
            }

            // Price range filter - Need to consider promotions
            // Filter by both GiaBan (original price) and potential final_price (after discount)
            // We'll filter after calculating final_price for each item
            $hasPriceFilter = ($request->has('min_price') && $request->min_price !== null && $request->min_price !== '') ||
                             ($request->has('max_price') && $request->max_price !== null && $request->max_price !== '');
            
            $minPrice = null;
            $maxPrice = null;
            if ($request->has('min_price') && $request->min_price !== null && $request->min_price !== '') {
                $minPrice = is_numeric($request->min_price) ? (float)$request->min_price : null;
            }
            if ($request->has('max_price') && $request->max_price !== null && $request->max_price !== '') {
                $maxPrice = is_numeric($request->max_price) ? (float)$request->max_price : null;
            }

            // If price filter is set, we need to filter after calculating final_price
            // So we'll get all items first, calculate final_price, then filter
            // For now, we'll use a broader filter on GiaBan to include items that might match after discount
            if ($hasPriceFilter) {
                // Filter by GiaBan with some margin to account for discounts
                // If max_price is set, we allow items up to max_price * 1.5 (assuming max 50% discount)
                // If min_price is set, we allow items from min_price (since discount can only lower price)
                if ($minPrice !== null) {
                    $query->whereRaw('CAST(GiaBan AS DECIMAL(10,2)) >= ?', [$minPrice]);
                }
                if ($maxPrice !== null) {
                    // Allow items up to max_price * 1.5 to account for potential discounts
                    $query->whereRaw('CAST(GiaBan AS DECIMAL(10,2)) <= ?', [$maxPrice * 1.5]);
                }
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'DV_SPID');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination - Get more items if price filter is active to account for filtering after discount calculation
            $perPage = $request->get('per_page', 15);
            $itemsToFetch = $hasPriceFilter ? $perPage * 3 : $perPage; // Fetch 3x more if filtering by price
            $items = $query->paginate($itemsToFetch);

            // Attach avg_rating and promotion data to each item
            $filteredItems = collect();
            foreach ($items as $it) {
                // Average rating (approved reviews only)
                $avg = $it->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
                $it->avg_rating = round($avg ?: 0, 1);
                $it->review_count = (int) $it->danhgias()->where('TrangThaiDuyet', 1)->count();

                // Get active promotions
                $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function ($q) use ($it) {
                    $q->where('dichvu_sanpham.DV_SPID', $it->DV_SPID);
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

                $it->discount_percent = (int)$discountPercent;
                $it->has_discount = $discountPercent > 0;
                $it->original_price = (int)$it->GiaBan;
                $it->final_price = $discountPercent > 0
                    ? (int)($it->GiaBan * (1 - $discountPercent / 100))
                    : (int)$it->GiaBan;

                // Apply price filter based on final_price
                if ($hasPriceFilter) {
                    $matchesMin = $minPrice === null || $it->final_price >= $minPrice;
                    $matchesMax = $maxPrice === null || $it->final_price <= $maxPrice;
                    if ($matchesMin && $matchesMax) {
                        $filteredItems->push($it);
                    }
                } else {
                    $filteredItems->push($it);
                }
            }

            // If we filtered, we need to rebuild pagination
            if ($hasPriceFilter) {
                $currentPage = $items->currentPage();
                $perPage = $request->get('per_page', 15);
                // Get all items to calculate total (not just current page)
                $allItems = $query->get();
                $allFiltered = collect();
                foreach ($allItems as $it) {
                    // Calculate final_price for each item
                    $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function ($q) use ($it) {
                        $q->where('dichvu_sanpham.DV_SPID', $it->DV_SPID);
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
                    $finalPrice = $discountPercent > 0
                        ? (int)($it->GiaBan * (1 - $discountPercent / 100))
                        : (int)$it->GiaBan;
                    
                    $matchesMin = $minPrice === null || $finalPrice >= $minPrice;
                    $matchesMax = $maxPrice === null || $finalPrice <= $maxPrice;
                    if ($matchesMin && $matchesMax) {
                        $allFiltered->push($it);
                    }
                }
                
                $total = $allFiltered->count();
                $items = new \Illuminate\Pagination\LengthAwarePaginator(
                    $filteredItems->forPage($currentPage, $perPage),
                    $total,
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );
            } else {
                // If no price filter, use filteredItems as items
                $items = $items->setCollection($filteredItems);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lay danh sach thanh cong',
                'data' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single service/product
     */
    public function show($id)
    {
        try {
            // Load fresh data to ensure we get the latest stock
            $item = DichVuSanPham::with(['loai', 'tonkho'])->find($id);
            
            // Refresh tonkho relationship to ensure latest data
            if ($item && $item->tonkho) {
                $item->tonkho->refresh();
            }

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay san pham/dich vu'
                ], 404);
            }

            // attach avg rating (only approved reviews)
            $avg = $item->danhgias()->where('TrangThaiDuyet', 1)->avg('SoSao');
            $item->avg_rating = round($avg ?: 0, 1);
            $item->review_count = (int) $item->danhgias()->where('TrangThaiDuyet', 1)->count();

            // Get active promotions for this item
            $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function ($q) use ($item) {
                $q->where('dichvu_sanpham.DV_SPID', $item->DV_SPID);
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

            $item->discount_percent = (int)$discountPercent;
            $item->has_discount = $discountPercent > 0;
            $item->original_price = (int)$item->GiaBan;
            $item->final_price = $discountPercent > 0
                ? (int)($item->GiaBan * (1 - $discountPercent / 100))
                : (int)$item->GiaBan;
            $item->promotions = $promotions;

            // Load reviews: approved reviews for everyone, plus pending reviews for the current customer
            $approvedReviews = $item->danhgias()
                ->with('khachhang:KhachHangID,HoTen')
                ->where('TrangThaiDuyet', 1)
                ->get();
            
            // If user is logged in, also include their pending reviews
            $userReviews = collect();
            if (auth('sanctum')->check()) {
                $user = auth('sanctum')->user();
                $khachHang = \App\Models\KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
                if ($khachHang) {
                    $userReviews = $item->danhgias()
                        ->with('khachhang:KhachHangID,HoTen')
                        ->where('KhachHangID', $khachHang->KhachHangID)
                        ->where('TrangThaiDuyet', 0)
                        ->get();
                }
            }
            
            // Merge and sort by date (newest first)
            $item->reviews = $approvedReviews->merge($userReviews)
                ->unique('DanhGiaID')
                ->sortByDesc('NgayDanhGia')
                ->values();

            // Calculate sold quantity - only from completed orders
            $soldCount = DB::table('chitietdonhang')
                ->join('donhang', 'chitietdonhang.DonHangID', '=', 'donhang.DonHangID')
                ->where('chitietdonhang.DV_SPID', $item->DV_SPID)
                ->where('donhang.TrangThaiDonHang', 'Hoàn thành')
                ->sum('chitietdonhang.SoLuong');
            
            $item->sold_count = (int)($soldCount ?? 0);
            
            // Ensure stock is included in response
            $item->stock = $item->tonkho ? $item->tonkho->SoLuongTon : 0;

            return response()->json([
                'success' => true,
                'message' => 'Lay thong tin thanh cong',
                'data' => $item
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay thong tin: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create new service/product (Admin only)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Ten' => 'required|string|max:255',
            'LoaiHinh' => 'required|in:1,2', // 1=Service, 2=Product
            'LoaiDV_SPID' => 'required|exists:LoaiDichVu,LoaiDV_SPID',
            'GiaBan' => 'required|numeric|min:0',
            'MoTa' => 'nullable|string',
            'HinhAnhURL' => 'nullable|string',
            'HinhAnh' => 'nullable|file|image|max:2048',
            'SoLuongTon' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $payload = $request->only([
                'Ten',
                'LoaiHinh',
                'LoaiDV_SPID',
                'GiaBan',
                'MoTa'
            ]);

            // Handle image upload if provided - store file in storage/app/public root and save only filename
            if ($request->hasFile('HinhAnh')) {
                $file = $request->file('HinhAnh');
                // determine prefix: default 'sp_' (Sản phẩm)
                $prefix = 'sp_';
                try {
                    $loaihinh = isset($payload['LoaiHinh']) ? (int)$payload['LoaiHinh'] : null;
                    $loaidv = isset($payload['LoaiDV_SPID']) ? $payload['LoaiDV_SPID'] : null;
                    if ($loaihinh === 1) {
                        $prefix = 'dv_';
                        if ($loaidv) {
                            $cat = LoaiDichVu::find($loaidv);
                            if ($cat && mb_stripos($cat->TenLoai, 'vaccine') !== false) {
                                $prefix = 'vc_';
                            }
                        }
                    } else {
                        $prefix = 'sp_';
                    }
                } catch (\Exception $e) {
                    $prefix = 'sp_';
                }

                $filename = $prefix . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('', $filename, 'public');
                // save only the filename in DB; frontend will resolve to /storage/{filename}
                $payload['HinhAnhURL'] = $filename;
            } elseif ($request->filled('HinhAnhURL')) {
                $payload['HinhAnhURL'] = $request->HinhAnhURL;
            }

            $item = DichVuSanPham::create($payload);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Them thanh cong',
                'data' => $item->load('loai')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Them that bai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update service/product (Admin only)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'Ten' => 'sometimes|required|string|max:255',
            'LoaiHinh' => 'sometimes|required|in:1,2',
            'LoaiDV_SPID' => 'sometimes|required|exists:LoaiDichVu,LoaiDV_SPID',
            'GiaBan' => 'sometimes|required|numeric|min:0',
            'MoTa' => 'nullable|string',
            'HinhAnhURL' => 'nullable|string',
            'HinhAnh' => 'nullable|file|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $item = DichVuSanPham::find($id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay san pham/dich vu'
                ], 404);
            }

            DB::beginTransaction();

            $payload = $request->only([
                'Ten',
                'LoaiHinh',
                'LoaiDV_SPID',
                'GiaBan',
                'MoTa'
            ]);

            // If new image uploaded, delete old and store new (store only filename)
            if ($request->hasFile('HinhAnh')) {
                // delete old file if exists
                if ($item->HinhAnhURL) {
                    try {
                        Storage::disk('public')->delete($item->HinhAnhURL);
                    } catch (\Exception $e) {
                        // ignore deletion errors
                    }
                }
                $file = $request->file('HinhAnh');
                // determine prefix based on effective LoaiHinh / LoaiDV_SPID (use request values if present else existing item's)
                $prefix = 'sp_';
                try {
                    $effectiveLoaiHinh = $request->has('LoaiHinh') ? (int)$request->LoaiHinh : (int)$item->LoaiHinh;
                    $effectiveLoaiDV = $request->has('LoaiDV_SPID') ? $request->LoaiDV_SPID : $item->LoaiDV_SPID;
                    if ($effectiveLoaiHinh === 1) {
                        $prefix = 'dv_';
                        if ($effectiveLoaiDV) {
                            $cat = LoaiDichVu::find($effectiveLoaiDV);
                            if ($cat && mb_stripos($cat->TenLoai, 'vaccine') !== false) {
                                $prefix = 'vc_';
                            }
                        }
                    } else {
                        $prefix = 'sp_';
                    }
                } catch (\Exception $e) {
                    $prefix = 'sp_';
                }

                $filename = $prefix . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('', $filename, 'public');
                $payload['HinhAnhURL'] = $filename;
            } elseif ($request->filled('HinhAnhURL')) {
                $payload['HinhAnhURL'] = $request->HinhAnhURL;
            }

            $item->update($payload);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cap nhat thanh cong',
                'data' => $item->load('loai')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Cap nhat that bai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete service/product (Admin only)
     */
    public function destroy($id)
    {
        try {
            $item = DichVuSanPham::find($id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay san pham/dich vu'
                ], 404);
            }

            DB::beginTransaction();
            // delete associated image file if exists
            if ($item->HinhAnhURL) {
                try {
                    Storage::disk('public')->delete($item->HinhAnhURL);
                } catch (\Exception $e) {
                    // ignore deletion errors
                }
            }
            $item->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Xoa thanh cong'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Xoa that bai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get only services (LoaiHinh = 1)
     */
    public function services(Request $request)
    {
        $request->merge(['LoaiHinh' => 1]);
        return $this->index($request);
    }

    /**
     * Get only products (LoaiHinh = 2)
     */
    public function products(Request $request)
    {
        $request->merge(['LoaiHinh' => 2]);
        return $this->index($request);
    }

    /**
     * Live search for autocomplete (header search)
     */
    public function liveSearch(Request $request)
    {
        try {
            $query = $request->get('q', '');
            if (empty($query)) {
                return response()->json([
                    'success' => true,
                    'data' => []
                ]);
            }

            $normalizedSearch = VietnameseHelper::normalizeSearchQuery($query);
            
            $items = DichVuSanPham::with('loai')
                ->where(function ($q) use ($query, $normalizedSearch) {
                    // Exact match with accents
                    $q->where('Ten', 'like', '%' . $query . '%')
                        ->orWhere('MoTa', 'like', '%' . $query . '%');
                    
                    // Match without accents using MySQL function
                    $q->orWhereRaw('LOWER(remove_vietnamese_accents(Ten)) LIKE ?', ['%' . $normalizedSearch . '%'])
                        ->orWhereRaw('LOWER(remove_vietnamese_accents(MoTa)) LIKE ?', ['%' . $normalizedSearch . '%']);
                })
                ->limit(10)
                ->get();

            // Format results for autocomplete
            $results = $items->map(function ($item) {
                $imageUrl = $item->HinhAnhURL 
                    ? asset('storage/' . $item->HinhAnhURL) 
                    : asset('images/default-pet.jpg');
                
                $typeLabel = $item->LoaiHinh == 1 ? 'Dịch vụ' : 'Sản phẩm';
                $url = $item->LoaiHinh == 1 
                    ? route('services.show', $item->DV_SPID)
                    : route('products.show', $item->DV_SPID);

                // Get active promotions for price calculation
                $promotions = \App\Models\KhuyenMai::whereHas('sanphams', function ($q) use ($item) {
                    $q->where('dichvu_sanpham.DV_SPID', $item->DV_SPID);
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

                $finalPrice = $discountPercent > 0
                    ? (int)($item->GiaBan * (1 - $discountPercent / 100))
                    : (int)$item->GiaBan;

                return [
                    'id' => $item->DV_SPID,
                    'name' => $item->Ten,
                    'type' => $item->LoaiHinh,
                    'type_label' => $typeLabel,
                    'final_price' => $finalPrice,
                    'original_price' => $discountPercent > 0 ? (int)$item->GiaBan : null,
                    'discount_percent' => $discountPercent > 0 ? $discountPercent : null,
                    'has_discount' => $discountPercent > 0,
                    'image' => $imageUrl,
                    'url' => $url,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi tim kiem: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Get items by category
     */
    public function byCategory($categoryId, Request $request)
    {
        try {
            $category = LoaiDichVu::find($categoryId);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay danh muc'
                ], 404);
            }

            $query = DichVuSanPham::with('loai')
                ->where('LoaiDV_SPID', $categoryId);

            // Filter by type if specified
            if ($request->has('LoaiHinh')) {
                $query->where('LoaiHinh', $request->LoaiHinh);
            }

            $perPage = $request->get('per_page', 15);
            $items = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Lay danh sach theo danh muc thanh cong',
                'data' => [
                    'category' => $category,
                    'items' => $items
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
            ], 500);
        }
    }
}
