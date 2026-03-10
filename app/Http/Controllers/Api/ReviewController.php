<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\DanhGia;
use App\Models\KhachHang;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function add(Request $req)
    {
        $req->validate(['DV_SPID' => 'required', 'DonHangID' => 'required', 'SoSao' => 'required|integer|min:1|max:5', 'BinhLuan' => 'nullable']);
        $user = $req->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

        $r = DanhGia::create([
            'KhachHangID' => $kh->KhachHangID,
            'DV_SPID' => $req->DV_SPID,
            'DonHangID' => $req->DonHangID,
            'SoSao' => $req->SoSao,
            'BinhLuan' => $req->BinhLuan,
            'NgayDanhGia' => now('Asia/Ho_Chi_Minh'),
            'TrangThaiDuyet' => 0
        ]);

        return response()->json(['message' => 'Gửi đánh giá thành công, chờ duyệt.', 'danhgia' => $r]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|exists:donhang,DonHangID',
                'rating' => 'required|array',
                'rating.*' => 'required|integer|min:1|max:5',
                'comment' => 'array',
                'comment.*' => 'nullable|string|max:500'
            ]);

            $order = DonHang::where('DonHangID', $request->order_id)
                ->whereHas('khachhang', function ($q) {
                    $q->where('TaiKhoanID', Auth::id());
                })
                ->where('TrangThaiDonHang', 3)
                ->firstOrFail();

            $orderProductIds = ChiTietDonHang::where('DonHangID', $order->DonHangID)
                ->pluck('DV_SPID')
                ->toArray();

            DB::beginTransaction();

            $reviewCount = 0;
            foreach ($request->rating as $productId => $rating) {
                if (!in_array($productId, $orderProductIds)) {
                    continue;
                }

                $existingReview = DanhGia::where('DonHangID', $order->DonHangID)
                    ->where('DV_SPID', $productId)
                    ->first();

                if ($existingReview) {
                    continue;
                }

                DanhGia::create([
                    'KhachHangID' => $order->KhachHangID,
                    'DV_SPID' => $productId,
                    'DonHangID' => $order->DonHangID,
                    'SoSao' => $rating,
                    'BinhLuan' => $request->comment[$productId] ?? null,
                    'NgayDanhGia' => now('Asia/Ho_Chi_Minh'),
                    'TrangThaiDuyet' => 0
                ]);

                $reviewCount++;
            }

            DB::commit();

            if ($reviewCount > 0) {
                return redirect()->route('orders')
                    ->with('success', "Cảm ơn bạn đã đánh giá {$reviewCount} sản phẩm! Đánh giá của bạn sẽ được hiển thị sau khi được duyệt.");
            } else {
                return redirect()->route('orders')
                    ->with('info', 'Bạn đã đánh giá các sản phẩm này rồi.');
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()
                ->with('error', 'Không tìm thấy đơn hàng hoặc bạn không có quyền đánh giá đơn hàng này.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi gửi đánh giá: ' . $e->getMessage());
        }
    }

    /**
     * Get customer's own reviews grouped by approval status
     * GET /api/v1/reviews/my-reviews
     */
    public function getMyReviews(Request $request)
    {
        try {
            $user = $request->user();
            $khachhang = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();

            if (!$khachhang) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy thông tin khách hàng'
                ], 404);
            }

            // Get approved reviews (TrangThaiDuyet = 1)
            $approved = DanhGia::with(['sanpham:DV_SPID,Ten,HinhAnhURL'])
                ->where('KhachHangID', $khachhang->KhachHangID)
                ->where('TrangThaiDuyet', 1)
                ->orderByDesc('NgayDanhGia')
                ->get();

            // Get pending reviews (TrangThaiDuyet = 0)
            $pending = DanhGia::with(['sanpham:DV_SPID,Ten,HinhAnhURL'])
                ->where('KhachHangID', $khachhang->KhachHangID)
                ->where('TrangThaiDuyet', 0)
                ->orderByDesc('NgayDanhGia')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'approved' => $approved,
                    'pending' => $pending
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách đánh giá: ' . $e->getMessage()
            ], 500);
        }
    }
}
