<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TonKho;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = TonKho::with(['product', 'product.loai'])->paginate(15);
        
        // Mức cảnh báo tồn kho thấp (có thể config sau, mặc định là 10)
        $lowStockThreshold = config('app.low_stock_threshold', 10);
        
        // Lấy danh sách sản phẩm có tồn kho thấp (chỉ sản phẩm, không phải dịch vụ)
        // Lấy danh sách DV_SPID của các sản phẩm (LoaiHinh = 2)
        $productIds = \App\Models\DichVuSanPham::where('LoaiHinh', 2)->pluck('DV_SPID');
        
        // Lấy tồn kho của các sản phẩm có số lượng < threshold
        $lowStockProducts = TonKho::with(['product', 'product.loai'])
            ->whereIn('DV_SPID', $productIds)
            ->where('SoLuongTon', '<', $lowStockThreshold)
            ->where('SoLuongTon', '>=', 0) // Không bao gồm số âm
            ->orderBy('SoLuongTon', 'asc')
            ->get()
            ->filter(function($item) {
                // Lọc bỏ các item không có product (phòng trường hợp product bị xóa)
                return $item->product !== null;
            });
        
        return view('admin.inventories.index', compact('inventories', 'lowStockProducts', 'lowStockThreshold'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'SoLuongTon' => 'required|integer|min:0'
        ]);

        $item = TonKho::findOrFail($id);
        $item->SoLuongTon = $request->SoLuongTon;
        $item->save();
        
        return redirect()->back()->with('success', 'Cập nhật tồn kho thành công!');
    }

    public function updateStock($id, $qty)
    {
        $item = TonKho::findOrFail($id);
        $item->SoLuongTon = $qty;
        $item->save();
        return back()->with('success', 'Cập nhật tồn kho');
    }
    
    /**
     * Get low stock products list (for AJAX requests)
     */
    public function getLowStock(Request $request)
    {
        $lowStockThreshold = config('app.low_stock_threshold', 10);
        
        // Lấy danh sách DV_SPID của các sản phẩm (LoaiHinh = 2)
        $productIds = \App\Models\DichVuSanPham::where('LoaiHinh', 2)->pluck('DV_SPID');
        
        // Lấy tồn kho của các sản phẩm có số lượng < threshold
        $lowStockProducts = TonKho::with(['product', 'product.loai'])
            ->whereIn('DV_SPID', $productIds)
            ->where('SoLuongTon', '<', $lowStockThreshold)
            ->where('SoLuongTon', '>=', 0)
            ->orderBy('SoLuongTon', 'asc')
            ->get()
            ->filter(function($item) {
                return $item->product !== null;
            })
            ->map(function($item) {
                return [
                    'id' => $item->DV_SPID,
                    'code' => $item->product->MaDV_SP ?? '',
                    'name' => $item->product->Ten ?? '',
                    'stock' => $item->SoLuongTon ?? 0,
                    'category' => $item->product->loai->TenLoai ?? '',
                ];
            })
            ->values();
        
        return response()->json([
            'data' => $lowStockProducts,
            'threshold' => $lowStockThreshold
        ]);
    }
}