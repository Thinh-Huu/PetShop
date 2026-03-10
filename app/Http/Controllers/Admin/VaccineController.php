<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VacXin;
use App\Models\DichVuSanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class VaccineController extends Controller
{
    private function isApiRequest($req)
    {
        return $req->is('api/*');
    }

    public function index(Request $request)
    {
        // If this is an API request, delegate to AdminAPIController
        if ($this->isApiRequest($request)) {
            $apiController = new \App\Http\Controllers\Api\AdminAPIController();
            return $apiController->vaccines();
        }

        // For web view, just return the view (data loaded via AJAX)
        return view('admin.vaccines.index');
    }

    public function create()
    {
        $products = DichVuSanPham::whereHas('loaidichvu', function($q) {
            $q->where('TenLoai', 'like', '%vaccine%')
              ->orWhere('TenLoai', 'like', '%vac%')
              ->orWhere('TenLoai', 'like', '%tiêm%');
        })->get();
        
        return view('admin.vaccines.create', compact('products'));
    }

    public function store(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'DV_SPID' => 'required|exists:DichVu_SanPham,DV_SPID',
            'NuocSanXuat' => 'required|string|max:255',
            'ThoiHanSuDung' => 'required|date',
        ]);

        if ($validator->fails()) {
            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $vaccine = VacXin::create($req->all());

            DB::commit();

            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Them vaccine thanh cong',
                    'data' => $vaccine->load('dichvu')
                ], 201);
            }

            return redirect()->route('admin.vaccines.index')->with('success', 'Thêm vaccine thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Them that bai: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Lỗi: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $vaccine = VacXin::with('dichvu')->findOrFail($id);
        $products = DichVuSanPham::whereHas('loaidichvu', function($q) {
            $q->where('TenLoai', 'like', '%vaccine%')
              ->orWhere('TenLoai', 'like', '%vac%')
              ->orWhere('TenLoai', 'like', '%tiêm%');
        })->get();
        
        return view('admin.vaccines.edit', compact('vaccine', 'products'));
    }

    public function show($id)
    {
        try {
            $vaccine = VacXin::with('dichvu')->find($id);

            if (!$vaccine) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay vaccine'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lay thong tin vaccine thanh cong',
                'data' => $vaccine
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay thong tin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'DV_SPID' => 'sometimes|required|exists:DichVu_SanPham,DV_SPID',
            'NuocSanXuat' => 'sometimes|required|string|max:255',
            'ThoiHanSuDung' => 'sometimes|required|date',
        ]);

        if ($validator->fails()) {
            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        try {
            $vaccine = VacXin::find($id);

            if (!$vaccine) {
                if ($this->isApiRequest($req)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Khong tim thay vaccine'
                    ], 404);
                }
                return back()->with('error', 'Không tìm thấy vaccine');
            }

            DB::beginTransaction();

            $vaccine->update($req->all());

            DB::commit();

            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cap nhat vaccine thanh cong',
                    'data' => $vaccine->load('dichvu')
                ]);
            }

            return redirect()->route('admin.vaccines.index')->with('success', 'Cập nhật vaccine thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cap nhat that bai: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function destroy($id, Request $req)
    {
        try {
            $vaccine = VacXin::find($id);

            if (!$vaccine) {
                if ($this->isApiRequest($req)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Khong tim thay vaccine'
                    ], 404);
                }
                return back()->with('error', 'Không tìm thấy vaccine');
            }

            DB::beginTransaction();

            $vaccine->delete();

            DB::commit();

            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xoa vaccine thanh cong'
                ]);
            }

            return redirect()->route('admin.vaccines.index')->with('success', 'Xóa vaccine thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($this->isApiRequest($req)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Xoa that bai: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }


    public function expiringSoon(Request $request)
    {
        try {
            $monthsBefore = $request->get('months', 3);
            $threshold = now()->addMonths($monthsBefore);
            
            $vaccines = VacXin::with('dichvu')
                ->where('ThoiHanSuDung', '<=', $threshold)
                ->where('ThoiHanSuDung', '>=', now())
                ->orderBy('ThoiHanSuDung')
                ->paginate(15);

            $expiredCount = VacXin::where('ThoiHanSuDung', '<', now())->count();
            
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lay danh sach vaccine sap het han thanh cong',
                    'data' => [
                        'vaccines' => $vaccines,
                        'expired_count' => $expiredCount,
                        'expiring_count' => $vaccines->count(),
                        'months_before' => $monthsBefore
                    ]
                ]);
            }

            return view('admin.vaccines.expiring', compact('vaccines', 'expiredCount', 'monthsBefore'));
        } catch (\Exception $e) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function expired(Request $request)
    {
        try {
            $vaccines = VacXin::with('dichvu')
                ->where('ThoiHanSuDung', '<', now())
                ->orderBy('ThoiHanSuDung', 'desc')
                ->paginate(15);
            
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lay danh sach vaccine da het han thanh cong',
                    'data' => [
                        'vaccines' => $vaccines,
                        'count' => $vaccines->count()
                    ]
                ]);
            }

            return view('admin.vaccines.expired', compact('vaccines'));
        } catch (\Exception $e) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function alert()
    {
        try {
            $monthsBefore = 3;
            $threshold = now()->addMonths($monthsBefore);
            
            $expiringSoon = VacXin::with('dichvu')
                ->where('ThoiHanSuDung', '<=', $threshold)
                ->where('ThoiHanSuDung', '>=', now())
                ->orderBy('ThoiHanSuDung')
                ->get();

            $expired = VacXin::with('dichvu')
                ->where('ThoiHanSuDung', '<', now())
                ->orderBy('ThoiHanSuDung', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Lay canh bao vaccine thanh cong',
                'data' => [
                    'expiring_soon' => $expiringSoon,
                    'expired' => $expired,
                    'total_alerts' => $expiringSoon->count() + $expired->count()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay canh bao: ' . $e->getMessage()
            ], 500);
        }
    }
}