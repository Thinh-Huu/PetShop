<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DichVuSanPham;
use App\Models\LoaiDichVu;
use App\Models\TonKho;
use App\Models\VacXin;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductAPIController extends Controller
{
    /**
     * Get all products with pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search', '');
            $categoryId = $request->get('category_id');
            $type = $request->get('type'); // 'San pham' or 'Dich vu'
            
            $query = DichVuSanPham::with(['loai', 'tonkho']);
            
            // Search filter
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('Ten', 'like', "%{$search}%")
                      ->orWhere('MaDV_SP', 'like', "%{$search}%")
                      ->orWhere('MoTa', 'like', "%{$search}%");
                });
            }
            
            // Category filter
            if ($categoryId) {
                $query->where('LoaiDV_SPID', $categoryId);
            }
            
            // Type filter
            if ($type) {
                $loaiHinhInt = $type == 'Dich vu' ? 1 : 2;
                $query->where('LoaiHinh', $loaiHinhInt);
            }

            // Ordering (default: newest -> DV_SPID desc)
            $order = $request->get('order', 'newest');
            if ($order === 'oldest') {
                $query->orderBy('DV_SPID', 'asc');
            } else {
                $query->orderBy('DV_SPID', 'desc');
            }
            
            $products = $query->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'data' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get product by ID
     */
    public function show($id)
    {
        try {
            $product = DichVuSanPham::with(['loai', 'tonkho', 'vacxin'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }

    /**
     * Create new product
     */
    public function store(Request $request)
    {
        // Check if this is a vaccine product
        $category = LoaiDichVu::find($request->LoaiDV_SPID);
        $isVaccine = $category && (
            stripos($category->TenLoai, 'vaccine') !== false || 
            stripos($category->TenLoai, 'vac') !== false ||
            stripos($category->TenLoai, 'tiêm') !== false
        );

        $rules = [
            'LoaiHinh' => 'required|in:San pham,Dich vu',
            'Ten' => 'required|string|max:255',
            'GiaBan' => 'required|numeric|min:0',
            'LoaiDV_SPID' => 'required|exists:LoaiDichVu,LoaiDV_SPID',
            'MoTa' => 'nullable|string',
            'DonViTinh' => 'nullable|string|max:50',
            'SoLuongTon' => 'nullable|integer|min:0',
            'HinhAnh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        // Add vaccine validation if needed
        if ($isVaccine) {
            $rules['NuocSanXuat'] = 'required|string|max:100';
            // ThoiHanSuDung must be today or in the future
            $rules['ThoiHanSuDung'] = 'required|date|after_or_equal:today';
            // NgaySanXuat (manufacture date) must be before or equal to ThoiHanSuDung
            $rules['NgaySanXuat'] = 'required|date|before_or_equal:ThoiHanSuDung';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Convert LoaiHinh string to int (1: Dịch vụ, 2: Sản phẩm)
            $loaiHinhInt = $request->LoaiHinh == 'Dich vu' ? 1 : 2;
            
            // Auto-generate product code. Use VC prefix for vaccines, SP for products, DV for services.
            if ($isVaccine) {
                $prefix = 'VC';
            } else {
                $prefix = $request->LoaiHinh == 'San pham' ? 'SP' : 'DV';
            }

            $lastProduct = DichVuSanPham::where('MaDV_SP', 'like', $prefix . '%')
                ->orderBy('DV_SPID', 'desc')
                ->first();

            if ($lastProduct) {
                $lastNumber = (int) substr($lastProduct->MaDV_SP, 2);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            // Use 3-digit padding as requested (VCxxx / SPxxx / DVxxx)
            $maDV_SP = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

            $data = [
                'MaDV_SP' => $maDV_SP,
                'Ten' => $request->Ten,
                'MoTa' => $request->MoTa,
                'DonViTinh' => $request->DonViTinh,
                'GiaBan' => $request->GiaBan,
                'LoaiDV_SPID' => $request->LoaiDV_SPID,
                'LoaiHinh' => $loaiHinhInt
            ];
            
            // Handle image upload
            if ($request->hasFile('HinhAnh')) {
                $path = $request->file('HinhAnh')->store('uploads/products', 'public');
                $data['HinhAnhURL'] = $path;
            }

            $product = DichVuSanPham::create($data);

            // Create inventory record
            TonKho::create([
                'DV_SPID' => $product->DV_SPID, 
                'SoLuongTon' => $request->SoLuongTon ?? 0
            ]);

            // If this is a vaccine, create vaccine record (store NgoaySanXuat if provided)
            if ($isVaccine && $request->filled('NuocSanXuat') && $request->filled('ThoiHanSuDung') && $request->filled('NgaySanXuat')) {
                VacXin::create([
                    'DV_SPID' => $product->DV_SPID,
                    'NuocSanXuat' => $request->NuocSanXuat,
                    'ThoiHanSuDung' => $request->ThoiHanSuDung,
                    'NgaySanXuat' => $request->NgaySanXuat
                ]);
            }

            // Reload with relationships
            $product->load('loai', 'tonkho');
            
            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update product
     */
    public function update(Request $request, $id)
    {
        // Determine if selected category is a vaccine category for update rules
        $categoryUpdate = LoaiDichVu::find($request->LoaiDV_SPID);
        $isVaccineUpdate = $categoryUpdate && (
            stripos($categoryUpdate->TenLoai, 'vaccine') !== false ||
            stripos($categoryUpdate->TenLoai, 'vac') !== false ||
            stripos($categoryUpdate->TenLoai, 'tiêm') !== false
        );

        $rules = [
            'LoaiHinh' => 'required|in:San pham,Dich vu',
            'Ten' => 'required|string|max:255',
            'GiaBan' => 'required|numeric|min:0',
            'LoaiDV_SPID' => 'required|exists:LoaiDichVu,LoaiDV_SPID',
            'MoTa' => 'nullable|string',
            'DonViTinh' => 'nullable|string|max:50',
            'SoLuongTon' => 'nullable|integer|min:0',
            'HinhAnh' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        if ($isVaccineUpdate) {
            $rules['NuocSanXuat'] = 'required|string|max:100';
            $rules['ThoiHanSuDung'] = 'required|date|after_or_equal:today';
            $rules['NgaySanXuat'] = 'required|date|before_or_equal:ThoiHanSuDung';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $product = DichVuSanPham::findOrFail($id);
            
            // Convert LoaiHinh string to int
            $loaiHinhInt = $request->LoaiHinh == 'Dich vu' ? 1 : 2;
            
            $data = [
                'Ten' => $request->Ten,
                'MoTa' => $request->MoTa,
                'DonViTinh' => $request->DonViTinh,
                'GiaBan' => $request->GiaBan,
                'LoaiDV_SPID' => $request->LoaiDV_SPID,
                'LoaiHinh' => $loaiHinhInt
            ];
            
            // Handle image upload
            if ($request->hasFile('HinhAnh')) {
                // Delete old image
                if ($product->HinhAnhURL) {
                    Storage::disk('public')->delete($product->HinhAnhURL);
                }
                
                $path = $request->file('HinhAnh')->store('uploads/products', 'public');
                $data['HinhAnhURL'] = $path;
            }

            $product->update($data);

            // Update inventory
            if ($request->has('SoLuongTon')) {
                $product->tonkho()->updateOrCreate(
                    ['DV_SPID' => $product->DV_SPID], 
                    ['SoLuongTon' => $request->SoLuongTon]
                );
            }

            // Handle vaccine info on update: create/update or delete depending on category
            if ($isVaccineUpdate) {
                if ($request->filled('NuocSanXuat') && $request->filled('ThoiHanSuDung') && $request->filled('NgaySanXuat')) {
                    VacXin::updateOrCreate(
                        ['DV_SPID' => $product->DV_SPID],
                        [
                            'NuocSanXuat' => $request->NuocSanXuat,
                            'ThoiHanSuDung' => $request->ThoiHanSuDung,
                            'NgaySanXuat' => $request->NgaySanXuat
                        ]
                    );
                }
            } else {
                // Not a vaccine category anymore - remove any existing vaccine record
                $product->vacxin()->delete();
            }

            // Reload with relationships
            $product->load('loai', 'tonkho');
            
            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete product
     */
    public function destroy($id)
    {
        try {
            $product = DichVuSanPham::findOrFail($id);
            
            // Delete image
            if ($product->HinhAnhURL) {
                Storage::disk('public')->delete($product->HinhAnhURL);
            }
            
            $product->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all categories for dropdown
     */
    public function getCategories()
    {
        try {
            // Support pagination and search for admin UI
            $perPage = request()->get('per_page', 20);
            $page = request()->get('page', 1);
            $search = request()->get('search', '');

            $query = LoaiDichVu::withCount('dichvus');

            if ($search) {
                $query->where('TenLoai', 'like', "%{$search}%");
            }

            $p = $query->orderBy('LoaiDV_SPID', 'desc')->paginate($perPage, ['*'], 'page', $page);

            // Map the relation count to the key the admin JS expects
            $items = $p->items();
            $items = array_map(function ($cat) {
                // Ensure standard fields and provide fallback for description
                return [
                    'LoaiDV_SPID' => $cat->LoaiDV_SPID,
                    'TenLoai' => $cat->TenLoai,
                    'MoTa' => $cat->MoTa,
                    'dichvusanpham_count' => isset($cat->dichvus_count) ? $cat->dichvus_count : 0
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
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
