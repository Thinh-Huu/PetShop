<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BenhAn;
use App\Models\ThuCung;

class BenhAnController extends Controller
{
    /**
     * List medical records for a pet (frontend)
     */
    public function index($petId, Request $request)
    {
        // Ensure user owns the pet (for web requests)
        $user = $request->user();

        $pet = ThuCung::with(['giongloai'])->find($petId);
        if (!$pet) {
            return redirect()->route('pets.index')->with('error', 'Không tìm thấy thú cưng');
        }

        if ($user && $user->khachhang) {
            if ($pet->KhachHangID != $user->khachhang->KhachHangID) {
                return redirect()->route('pets.index')->with('error', 'Bạn không có quyền xem bệnh án của thú cưng này');
            }
        }

        $benhans = $pet->benhan()->with(['nhanvien'])->orderByDesc('NgayKham')->get();

        return view('pets.benh_an_list', compact('pet', 'benhans'));
    }

    /**
     * Show a medical record detail
     */
    public function show($id, Request $request)
    {
        $benhAn = BenhAn::with(['thucung.giongloai', 'nhanvien', 'chuandoan', 'donthuoc', 'ketquaxetnghiem', 'lichtaikham'])->find($id);
        if (!$benhAn) {
            return redirect()->route('pets.index')->with('error', 'Không tìm thấy bệnh án');
        }

        // Ownership check: if frontend user, ensure they own the pet
        $user = $request->user();
        if ($user && $user->khachhang) {
            if ($benhAn->ThuCungID && $benhAn->thucung && $benhAn->thucung->KhachHangID != $user->khachhang->KhachHangID) {
                return redirect()->route('pets.index')->with('error', 'Bạn không có quyền xem bệnh án này');
            }
        }

        return view('benh_an.show', compact('benhAn'));
    }
}
