<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use App\Models\KhachHang;
use App\Models\DichVuSanPham;
use App\Models\DanhGia;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $req)
    {
        $req->validate([
            'DiaChiGiaoHang' => 'required',
            'PhuongThucTT' => 'required|in:COD,VNPay'
        ]);

        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        if (!$kh) {
            if ($req->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy khách hàng'], 404);
            }
            return redirect()->back()->with('error', 'Không tìm thấy khách hàng');
        }

        // For mobile app: get cart from request body, for web: get from session
        $cart = $req->has('cart_items') ? $req->cart_items : $req->session()->get('cart', []);
        if (empty($cart)) {
            if ($req->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Giỏ hàng trống'], 400);
            }
            return redirect()->route('cart')->with('error', 'Giỏ hàng trống');
        }

        DB::beginTransaction();
        try {
            // Calculate totals using current product prices and active promotions
            $subtotal = 0;
            $discountTotal = 0;
            $phiVanChuyen = 0; // keep zero for now (can be extended)

            foreach ($cart as $it) {
                $prod = DichVuSanPham::find($it['DV_SPID']);
                if (!$prod) continue;

                $originalPrice = $prod->GiaBan;

                // Find active promotion for this product.
                // Apply promotion if it is explicitly linked to the product OR if the promotion
                // has no rows in `apdungkhuyenmai` (treated as a global promotion).
                $promotion = DB::table('khuyenmai')
                    ->where('khuyenmai.TrangThai', 1)
                    ->where('khuyenmai.NgayBatDau', '<=', now())
                    ->where('khuyenmai.NgayKetThuc', '>=', now())
                    ->where(function ($q) use ($prod) {
                        $q->whereExists(function ($qe) use ($prod) {
                            $qe->select(DB::raw(1))
                                ->from('apdungkhuyenmai')
                                ->whereRaw('apdungkhuyenmai.KhuyenMaiID = khuyenmai.KhuyenMaiID')
                                ->where('apdungkhuyenmai.DV_SPID', $prod->DV_SPID);
                        })
                            ->orWhereNotExists(function ($qe) {
                                $qe->select(DB::raw(1))
                                    ->from('apdungkhuyenmai')
                                    ->whereRaw('apdungkhuyenmai.KhuyenMaiID = khuyenmai.KhuyenMaiID');
                            });
                    })
                    ->select('khuyenmai.*')
                    ->first();

                $discountedPrice = $originalPrice;
                if ($promotion) {
                    $discountedPrice = $originalPrice * (1 - ($promotion->PhanTramGiamGia / 100));
                }

                $qty = isset($it['SoLuong']) ? (int)$it['SoLuong'] : 1;
                $subtotal += $originalPrice * $qty;
                $discountTotal += ($originalPrice - $discountedPrice) * $qty;
            }

            $tong = $subtotal - $discountTotal + $phiVanChuyen;

            // Tạo đơn hàng với trạng thái "Chờ xác nhận"
            $don = DonHang::create([
                'KhachHangID' => $kh->KhachHangID,
                'NgayDat' => now(),
                'TongTien' => $tong,
                'TrangThaiDonHang' => 1, // Chờ xác nhận
                'PhuongThucTT' => $req->PhuongThucTT,
                'DiaChiGiaoHang' => $req->DiaChiGiaoHang,
                'PhiVanChuyen' => 0
            ]);

            // Tạo chi tiết đơn hàng (save discounted unit price and discount amount)
            foreach ($cart as $it) {
                $prod = DichVuSanPham::find($it['DV_SPID']);
                if (!$prod) continue;

                $originalPrice = $prod->GiaBan;
                $promotion = DB::table('khuyenmai')
                    ->where('khuyenmai.TrangThai', 1)
                    ->where('khuyenmai.NgayBatDau', '<=', now())
                    ->where('khuyenmai.NgayKetThuc', '>=', now())
                    ->where(function ($q) use ($prod) {
                        $q->whereExists(function ($qe) use ($prod) {
                            $qe->select(DB::raw(1))
                                ->from('apdungkhuyenmai')
                                ->whereRaw('apdungkhuyenmai.KhuyenMaiID = khuyenmai.KhuyenMaiID')
                                ->where('apdungkhuyenmai.DV_SPID', $prod->DV_SPID);
                        })
                            ->orWhereNotExists(function ($qe) {
                                $qe->select(DB::raw(1))
                                    ->from('apdungkhuyenmai')
                                    ->whereRaw('apdungkhuyenmai.KhuyenMaiID = khuyenmai.KhuyenMaiID');
                            });
                    })
                    ->select('khuyenmai.*')
                    ->first();

                $discountedPrice = $originalPrice;
                $discountPercent = 0;
                if ($promotion) {
                    $discountPercent = $promotion->PhanTramGiamGia;
                    $discountedPrice = $originalPrice * (1 - ($discountPercent / 100));
                }

                $qty = isset($it['SoLuong']) ? (int)$it['SoLuong'] : 1;

                ChiTietDonHang::create([
                    'DonHangID' => $don->DonHangID,
                    'DV_SPID' => $it['DV_SPID'],
                    'SoLuong' => $qty,
                    'GiaBan' => $discountedPrice,
                    'GiamGia' => $originalPrice - $discountedPrice
                ]);
            }

            DB::commit();

            // Xóa giỏ hàng
            $req->session()->forget('cart');

            // Xử lý theo phương thức thanh toán
            if ($req->PhuongThucTT === 'COD') {
                // Thanh toán tiền mặt - kết thúc quy trình
                if ($req->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Đặt hàng thành công',
                        'order_id' => $don->DonHangID,
                        'payment_method' => 'COD'
                    ]);
                }
                return redirect()->route('orders')->with('success', 'Đặt hàng thành công! Mã đơn hàng: #' . $don->DonHangID);
            } else if ($req->PhuongThucTT === 'VNPay') {
                // Chuyển hướng đến VNPay
                if ($req->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Đơn hàng đã được tạo',
                        'order_id' => $don->DonHangID,
                        'amount' => $tong,
                        'payment_method' => 'VNPay',
                        'redirect_to_payment' => true
                    ]);
                }
                // Redirect to VNPay payment
                $paymentController = new \App\Http\Controllers\PaymentController();
                $paymentRequest = new Request([
                    'order_id' => $don->DonHangID,
                    'amount' => $tong
                ]);
                return $paymentController->vnpay_payment($paymentRequest);
            } else {
                // Các phương thức khác (Momo, etc.)
                if ($req->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Phương thức thanh toán chưa được hỗ trợ'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Phương thức thanh toán chưa được hỗ trợ');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            if ($req->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Lỗi', 'error' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        }
    }

    public function listOrders(Request $req)
    {
        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        $orders = DonHang::where('KhachHangID', $kh->KhachHangID)
            ->with(['chitietdonhang', 'nhanvienxuly.taikhoan'])
            ->orderBy('NgayDat', 'desc')
            ->get();
        return response()->json($orders);
    }

    public function show($id)
    {
        $order = DonHang::with([
            'khachhang.taikhoan',
            'chitietdonhang.product',
            'nhanvienxuly.taikhoan',
            'thanhtoan'
        ])->find($id);

        if (!$order) {
            return response()->json(['message' => 'Không tìm thấy đơn hàng'], 404);
        }

        // Load reviews for this order
        if ($order->chitietdonhang) {
            $productIds = $order->chitietdonhang->pluck('DV_SPID')->toArray();

            // Get all reviews for these products in this order
            $reviews = DanhGia::where('DonHangID', $id)
                ->whereIn('DV_SPID', $productIds)
                ->get()
                ->keyBy('DV_SPID');

            // Attach review info to each order item
            foreach ($order->chitietdonhang as $item) {
                $item->has_review = $reviews->has($item->DV_SPID);
                if ($item->has_review) {
                    $item->review = $reviews->get($item->DV_SPID);
                }
            }
        }

        return response()->json($order);
    }

    public function index()
    {
        $user = auth('sanctum')->user();

        // Kiểm tra xem tài khoản có liên kết với khách hàng không
        if (!$user || !$user->khachhang) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập lại');
        }

        // Lấy danh sách đơn hàng của khách hàng hiện tại
        $orders = DonHang::with(['chitietdonhang.product', 'thanhtoan', 'nhanvienxuly.taikhoan'])
            ->where('KhachHangID', $user->khachhang->KhachHangID)
            ->orderByDesc('NgayDat')
            ->get();

        // Attach existing reviews for each order (if any) so frontend can decide whether to allow sending reviews again
        /** @var DonHang $ord */
        foreach ($orders as $ord) {
            /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\DanhGia[] $reviews */
            $reviews = \App\Models\DanhGia::where('DonHangID', $ord->DonHangID)->get();
            $ord->setAttribute('reviews', $reviews);
            $ord->setAttribute('reviews_sent', $reviews->isNotEmpty());
        }

        return view('orders.index', compact('orders'));
    }

    /**
     * In hóa đơn cho khách hàng
     */
    public function print($id)
    {
        $user = auth('sanctum')->user();

        if (!$user || !$user->khachhang) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập');
        }

        // Lấy đơn hàng và kiểm tra quyền sở hữu
        $order = DonHang::with([
            'khachhang.taikhoan',
            'chitietdonhang.product',
            'thanhtoan',
            'nhanvienxuly.taikhoan'
        ])
            ->where('DonHangID', $id)
            ->where('KhachHangID', $user->khachhang->KhachHangID)
            ->firstOrFail();

        return view('orders.print', compact('order'));
    }
}
