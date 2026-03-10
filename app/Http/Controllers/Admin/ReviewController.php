<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhGia;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = DanhGia::with('product', 'khachhang')->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve($id)
    {
        $review = DanhGia::findOrFail($id);
        $review->TrangThaiDuyet = 1;
        $review->save();
        return back()->with('success', 'Đã duyệt đánh giá');
    }

    public function destroy($id)
    {
        DanhGia::destroy($id);
        return back()->with('success', 'Đã xóa đánh giá');
    }
}