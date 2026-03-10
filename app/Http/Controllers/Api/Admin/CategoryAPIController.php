<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoaiDichVu;
use Illuminate\Support\Facades\Validator;

class CategoryAPIController extends Controller
{
    /**
     * Get all categories with pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 20);
            $search = $request->get('search', '');
            
            $query = LoaiDichVu::withCount('dichvus');
            
            // Search filter
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('TenLoai', 'like', "%{$search}%")
                      ->orWhere('MoTa', 'like', "%{$search}%");
                });
            }
            
            $categories = $query->paginate($perPage);

            // Map relation count to the key admin JS expects (dichvusanpham_count)
            $items = $categories->items();
            $items = array_map(function ($cat) {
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
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'from' => $categories->firstItem(),
                    'to' => $categories->lastItem()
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
     * Get category by ID
     */
    public function show($id)
    {
        try {
            $category = LoaiDichVu::with('dichvus')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }
    }

    /**
     * Create new category
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TenLoai' => 'required|unique:LoaiDichVu,TenLoai|max:255',
            'MoTa' => 'nullable|string'
        ], [
            'TenLoai.required' => 'Tên loại dịch vụ là bắt buộc',
            'TenLoai.unique' => 'Tên loại dịch vụ đã tồn tại',
            'TenLoai.max' => 'Tên loại dịch vụ không được quá 255 ký tự'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = LoaiDichVu::create([
                'TenLoai' => $request->TenLoai,
                'MoTa' => $request->MoTa
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => $category
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update category
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TenLoai' => 'required|max:255|unique:LoaiDichVu,TenLoai,' . $id . ',LoaiDV_SPID',
            'MoTa' => 'nullable|string'
        ], [
            'TenLoai.required' => 'Tên loại dịch vụ là bắt buộc',
            'TenLoai.unique' => 'Tên loại dịch vụ đã tồn tại',
            'TenLoai.max' => 'Tên loại dịch vụ không được quá 255 ký tự'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = LoaiDichVu::findOrFail($id);
            
            $category->update([
                'TenLoai' => $request->TenLoai,
                'MoTa' => $request->MoTa
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully',
                'data' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete category
     */
    public function destroy($id)
    {
        try {
            $category = LoaiDichVu::findOrFail($id);
            
            // Check if category has products/services
            if ($category->dichvus()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa loại dịch vụ đang có sản phẩm/dịch vụ'
                ], 400);
            }
            
            $category->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
