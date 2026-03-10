<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhGia;
use App\Models\KhachHang;
use App\Models\DonHang;
use App\Models\ChiTietDonHang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function add(Request $req)
    {
        $req->validate(['DV_SPID' => 'required', 'DonHangID' => 'required', 'SoSao' => 'required|integer|min:1|max:5', 'BinhLuan' => 'nullable']);
        $user = auth('sanctum')->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        if (!$kh) return response()->json(['message' => 'Không tìm thấy khách hàng'], 404);

        $order = DonHang::where('DonHangID', $req->DonHangID)
            ->where('KhachHangID', $kh->KhachHangID)
            ->where(function ($q) {
                $q->where('TrangThaiDonHang', 'Hoàn thành')
                    ->orWhere('TrangThaiDonHang', 3);
            })
            ->first();
        if (!$order) return response()->json(['message' => 'Đơn hàng không hợp lệ hoặc chưa hoàn thành'], 403);

        $chitiet = ChiTietDonHang::where('DonHangID', $req->DonHangID)
            ->where('DV_SPID', $req->DV_SPID)
            ->first();
        if (!$chitiet) return response()->json(['message' => 'Sản phẩm không có trong đơn hàng này'], 403);

        $exists = DanhGia::where('KhachHangID', $kh->KhachHangID)
            ->where('DV_SPID', $req->DV_SPID)
            ->where('DonHangID', $req->DonHangID)
            ->exists();
        if ($exists) return response()->json(['message' => 'Bạn đã đánh giá sản phẩm này rồi'], 400);

        $review = DanhGia::create([
            'KhachHangID' => $kh->KhachHangID,
            'DV_SPID' => $req->DV_SPID,
            'DonHangID' => $req->DonHangID,
            'SoSao' => $req->SoSao,
            'BinhLuan' => $req->BinhLuan,
            'NgayDanhGia' => now(),
            'TrangThaiDuyet' => 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đánh giá thành công, đang chờ duyệt',
            'danhgia' => $review
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'DV_SPID' => 'required',
            'DonHangID' => 'required',
            'SoSao' => 'required|integer|min:1|max:5',
            'BinhLuan' => 'nullable'
        ]);

        $user = auth('sanctum')->user();
        $kh = KhachHang::where('TaiKhoanID', $user->TaiKhoanID)->first();
        if (!$kh) {
            return redirect()->back()->with('error', 'Không tìm thấy khách hàng');
        }

        $order = DonHang::where('DonHangID', $req->DonHangID)
            ->where('KhachHangID', $kh->KhachHangID)
            ->where(function ($q) {
                $q->where('TrangThaiDonHang', 'Hoàn thành')
                    ->orWhere('TrangThaiDonHang', 3);
            })
            ->first();
        if (!$order) {
            return redirect()->back()->with('error', 'Đơn hàng không hợp lệ hoặc chưa hoàn thành');
        }

        $chitiet = ChiTietDonHang::where('DonHangID', $req->DonHangID)
            ->where('DV_SPID', $req->DV_SPID)
            ->first();
        if (!$chitiet) {
            return redirect()->back()->with('error', 'Sản phẩm không có trong đơn hàng này');
        }

        $exists = DanhGia::where('KhachHangID', $kh->KhachHangID)
            ->where('DV_SPID', $req->DV_SPID)
            ->where('DonHangID', $req->DonHangID)
            ->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi');
        }

        DanhGia::create([
            'KhachHangID' => $kh->KhachHangID,
            'DV_SPID' => $req->DV_SPID,
            'DonHangID' => $req->DonHangID,
            'SoSao' => $req->SoSao,
            'BinhLuan' => $req->BinhLuan,
            'NgayDanhGia' => now(),
            'TrangThaiDuyet' => 0
        ]);

        return redirect()->back()->with('success', 'Đánh giá thành công, đang chờ duyệt');
    }
}
