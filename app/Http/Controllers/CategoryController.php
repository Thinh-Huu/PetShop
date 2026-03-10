<?php

namespace App\Http\Controllers;

use App\Models\LoaiDichVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Get all categories
     */
    public function index(Request $request)
    {
        try {
            $query = LoaiDichVu::query();

            // Include count of services/products
            if ($request->get('with_counts', false)) {
                $query->withCount(['dichvus']);
            }

            // Search by name
            if ($request->has('search')) {
                $query->where('TenLoai', 'like', '%' . $request->search . '%');
            }

            if ($request->get('paginate', true)) {
                $perPage = $request->get('per_page', 15);
                $categories = $query->paginate($perPage);
            } else {
                $categories = $query->get();
            }

            return response()->json([
                'success' => true,
                'message' => 'Lay danh sach danh muc thanh cong',
                'data' => $categories
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single category
     */
    public function show($id)
    {
        try {
            $category = LoaiDichVu::withCount(['dichvus'])->find($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay danh muc'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lay thong tin danh muc thanh cong',
                'data' => $category
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay thong tin: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create new category (Admin only)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'TenLoai' => 'required|string|max:255|unique:LoaiDichVu,TenLoai',
            'MoTa' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $category = LoaiDichVu::create($request->only(['TenLoai', 'MoTa']));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Them danh muc thanh cong',
                'data' => $category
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
     * Update category (Admin only)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TenLoai' => 'sometimes|required|string|max:255|unique:LoaiDichVu,TenLoai,' . $id . ',LoaiDV_SPID',
            'MoTa' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = LoaiDichVu::find($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay danh muc'
                ], 404);
            }

            DB::beginTransaction();

            $category->update($request->only(['TenLoai', 'MoTa']));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Cap nhat danh muc thanh cong',
                'data' => $category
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
     * Delete category (Admin only)
     */
    public function destroy($id)
    {
        try {
            $category = LoaiDichVu::find($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay danh muc'
                ], 404);
            }

            // Check if category has services/products
            $count = $category->dichvus()->count();
            if ($count > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong the xoa danh muc co san pham/dich vu'
                ], 422);
            }

            DB::beginTransaction();
            $category->delete();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Xoa danh muc thanh cong'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Xoa that bai: ' . $e->getMessage()
            ], 500);
        }
    }
}
