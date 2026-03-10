<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DichVuSanPham;
use App\Models\KhuyenMai;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Lấy số lượng sản phẩm trong giỏ
    public function getCount(Request $req){
        $cart = $req->session()->get('cart', []);
        // Return total quantity (sum of SoLuong) instead of number of distinct products
        $totalQty = array_reduce($cart, function($carry, $item) {
            return $carry + (isset($item['SoLuong']) ? (int)$item['SoLuong'] : 0);
        }, 0);

        return response()->json([
            'success' => true,
            'count' => $totalQty
        ]);
    }

    // Lấy nội dung giỏ (session) với đầy đủ thông tin
    public function getCart(Request $req){
        $cart = $req->session()->get('cart', []);
        
        // Nếu yêu cầu chi tiết
        if ($req->has('detailed')) {
            $cartItems = $this->getDetailedCart($cart);
            $calculations = $this->calculateTotals($cartItems);
            // Try to pull a default shipping address from the authenticated customer's profile
            $userAddress = '';
            try {
                if ($req->user()) {
                    $kh = $req->user()->khachhang;
                    if ($kh) {
                        // Prefer DiaChiGiaoHang, fall back to DiaChi (compat alias)
                        $userAddress = $kh->DiaChiGiaoHang ?? ($kh->DiaChi ?? '');
                    }
                }
            } catch (\Exception $e) {
                // ignore and keep empty address
                $userAddress = '';
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'items' => $cartItems,
                    'subtotal' => $calculations['subtotal'],
                    'discount' => $calculations['discount'],
                    'total' => $calculations['total'],
                    'userAddress' => $userAddress
                ]
            ]);
        }
        
        return response()->json([
            'success' => true,
            'data' => $cart
        ]);
    }
    
    // Helper: Get detailed cart with product info
    private function getDetailedCart($cart) {
        return collect($cart)->map(function($item) {
            $product = DichVuSanPham::with(['loai', 'tonkho'])->find($item['DV_SPID']);
            
            if (!$product) return null;
            
            // Tìm khuyến mãi
            $promotion = DB::table('apdungkhuyenmai')
                ->join('khuyenmai', 'apdungkhuyenmai.KhuyenMaiID', '=', 'khuyenmai.KhuyenMaiID')
                ->where('apdungkhuyenmai.DV_SPID', $product->DV_SPID)
                ->where('khuyenmai.TrangThai', 1)
                ->where('khuyenmai.NgayBatDau', '<=', now())
                ->where('khuyenmai.NgayKetThuc', '>=', now())
                ->select('khuyenmai.*')
                ->first();
            
            $originalPrice = $product->GiaBan;
            $discountedPrice = $originalPrice;
            $discountPercent = 0;
            
            if ($promotion) {
                $discountPercent = $promotion->PhanTramGiamGia;
                $discountedPrice = $originalPrice * (1 - $discountPercent / 100);
            }
            
            // Get stock info
            $stockQuantity = $product->tonkho ? $product->tonkho->SoLuongTon : 0;
            
            return [
                'DV_SPID' => $product->DV_SPID,
                'Ten' => $product->Ten,
                'HinhAnhURL' => $product->HinhAnhURL,
                'LoaiDichVu' => $product->loai ? $product->loai->TenLoai : null,
                'SoLuong' => $item['SoLuong'],
                'GiaBan' => $originalPrice,
                'GiaKhuyenMai' => $discountedPrice,
                'PhanTramGiamGia' => $discountPercent,
                'ThanhTien' => $discountedPrice * $item['SoLuong'],
                'TienTietKiem' => ($originalPrice - $discountedPrice) * $item['SoLuong'],
                'SoLuongTon' => $stockQuantity,
                'promotion' => $promotion ? [
                    'KhuyenMaiID' => $promotion->KhuyenMaiID,
                    'TenChuongTrinh' => $promotion->TenChuongTrinh,
                    'PhanTramGiamGia' => $promotion->PhanTramGiamGia,
                    'NgayBatDau' => $promotion->NgayBatDau,
                    'NgayKetThuc' => $promotion->NgayKetThuc
                ] : null
            ];
        })->filter()->values()->all();
    }
    
    // Helper: Calculate totals
    private function calculateTotals($cartItems) {
        $subtotal = 0;
        $discount = 0;
        
        foreach ($cartItems as $item) {
            $subtotal += $item['GiaBan'] * $item['SoLuong'];
            $discount += $item['TienTietKiem'];
        }
        
        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $subtotal - $discount
        ];
    }

    public function add(Request $req){
        // Require authentication for API-based cart operations (prevent guests)
        if (!$req->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng',
                'redirect' => route('login')
            ], 401);
        }

        $req->validate([
            'dv_spid' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $productId = $req->dv_spid ?? $req->DV_SPID;
        $quantity = $req->quantity ?? $req->qty;
        
        $product = DichVuSanPham::find($productId);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm'
            ], 404);
        }
        
        $cart = $req->session()->get('cart', []);
        
        if (isset($cart[$product->DV_SPID])){
            $cart[$product->DV_SPID]['SoLuong'] += $quantity;
        } else {
            $cart[$product->DV_SPID] = [
                'DV_SPID' => $product->DV_SPID,
                'Ten' => $product->Ten,
                'GiaBan' => (float)$product->GiaBan,
                'SoLuong' => $quantity,
                'HinhAnhURL' => $product->HinhAnhURL
            ];
        }
        $req->session()->put('cart', $cart);

        // Compute total quantity
        $totalQty = array_reduce($cart, function($carry, $item) {
            return $carry + (isset($item['SoLuong']) ? (int)$item['SoLuong'] : 0);
        }, 0);

        return response()->json([
            'success' => true,
            'message' => 'Thêm vào giỏ thành công',
            'count' => $totalQty
        ]);
    }

    public function remove(Request $req){
        // Auth required for API cart remove
        if (!$req->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập',
                'redirect' => route('login')
            ], 401);
        }

        $req->validate(['dv_spid' => 'required']);
        
        $productId = $req->dv_spid ?? $req->DV_SPID;
        $cart = $req->session()->get('cart', []);
        
        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không có trong giỏ hàng'
            ], 404);
        }
        
        unset($cart[$productId]);
        $req->session()->put('cart', $cart);

        $totalQty = array_reduce($cart, function($carry, $item) {
            return $carry + (isset($item['SoLuong']) ? (int)$item['SoLuong'] : 0);
        }, 0);

        return response()->json([
            'success' => true,
            'message' => 'Xóa thành công',
            'count' => $totalQty
        ]);
    }

    public function clear(Request $req){
        // Auth required for API cart clear
        if (!$req->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập',
                'redirect' => route('login')
            ], 401);
        }

        // After clearing, total quantity is zero
        $req->session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa giỏ hàng',
            'count' => 0
        ]);
    }

    public function update(Request $req){
        // Auth required for API cart update
        if (!$req->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập',
                'redirect' => route('login')
            ], 401);
        }

        $req->validate([
            'dv_spid' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $productId = $req->dv_spid ?? $req->DV_SPID;
        $quantity = $req->quantity ?? $req->qty;
        
        $cart = $req->session()->get('cart', []);
        
        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không có trong giỏ hàng'
            ], 404);
        }
        
        $cart[$productId]['SoLuong'] = $quantity;
        $req->session()->put('cart', $cart);
        
        // Get detailed cart for response
        $cartItems = $this->getDetailedCart($cart);
        $calculations = $this->calculateTotals($cartItems);
        
        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thành công',
            'data' => [
                'items' => $cartItems,
                'subtotal' => $calculations['subtotal'],
                'discount' => $calculations['discount'],
                'total' => $calculations['total']
            ]
        ]);
    }

    public function index()
    {
        // Lấy giỏ hàng từ session
        $cart = session()->get('cart', []);

        // Chuyển cart thành collection với relationships và promotion
        $cartItems = collect($cart)->map(function($item) {
            $product = DichVuSanPham::with(['loai', 'tonkho'])->find($item['DV_SPID']);
            
            // Tìm khuyến mãi đang hoạt động cho sản phẩm này
            $promotion = null;
            if ($product) {
                $promotion = DB::table('apdungkhuyenmai')
                    ->join('khuyenmai', 'apdungkhuyenmai.KhuyenMaiID', '=', 'khuyenmai.KhuyenMaiID')
                    ->where('apdungkhuyenmai.DV_SPID', $product->DV_SPID)
                    ->where('khuyenmai.TrangThai', 1)
                    ->where('khuyenmai.NgayBatDau', '<=', now())
                    ->where('khuyenmai.NgayKetThuc', '>=', now())
                    ->select('khuyenmai.*')
                    ->first();
            }
            
            $originalPrice = $product ? $product->GiaBan : 0;
            $discountedPrice = $originalPrice;
            
            if ($promotion) {
                $discountedPrice = $originalPrice * (1 - $promotion->PhanTramGiamGia / 100);
            }
            
            return (object)[
                'SoLuong' => $item['SoLuong'],
                'product' => $product,
                'promotion' => $promotion,
                'originalPrice' => $originalPrice,
                'discountedPrice' => $discountedPrice,
                'totalOriginal' => $originalPrice * $item['SoLuong'],
                'totalDiscounted' => $discountedPrice * $item['SoLuong']
            ];
        });

        $subtotal = 0;
        $totalDiscount = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $subtotal += $item->totalOriginal;
                $totalDiscount += ($item->totalOriginal - $item->totalDiscounted);
            }
        }

        $total = $subtotal - $totalDiscount;

        return view('cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'discount' => $totalDiscount,
            'total' => $total,
        ]);
    }
}