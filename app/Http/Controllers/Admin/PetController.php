<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ThuCung;
use App\Models\KhachHang;
use App\Models\GiongLoaiThuCung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index()
    {
        $pets = ThuCung::with('khachhang', 'giongloai')->paginate(15);
        return view('admin.pets.index', compact('pets'));
    }

    public function create()
    {
        $owners = KhachHang::all();
        $breeds = GiongLoaiThuCung::all();
        return view('admin.pets.create', compact('owners', 'breeds'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'TenThuCung' => 'required',
            'GiongLoaiID' => 'required|exists:GiongLoaiThuCung,GiongLoaiID',
            'KhachHangID' => 'required|exists:KhachHang,KhachHangID',
            'GioiTinh' => 'required|string',
            'AnhDaiDien' => 'nullable|image|max:2048'
        ]);

        $data = $req->only(['KhachHangID', 'TenThuCung', 'GiongLoaiID', 'NgaySinh', 'MauLong', 'CanNang', 'GhiChu', 'GioiTinh']);
        // handle file upload - follow public-facing pet flow: move file to public/storage/pets and store 'storage/pets/{filename}' in DB
        if ($req->hasFile('AnhDaiDien') && $req->file('AnhDaiDien')->isValid()) {
            $file = $req->file('AnhDaiDien');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/pets'), $filename);
            $data['AnhDaiDienURL'] = 'storage/pets/' . $filename;
        }

        ThuCung::create($data);
        return redirect()->route('admin.pets.index')->with('success', 'Thêm thú cưng thành công');
    }

    public function edit($id)
    {
        $pet = ThuCung::with('khachhang', 'giongloai')->findOrFail($id);
        $owners = KhachHang::all();
        $breeds = GiongLoaiThuCung::all();
        return view('admin.pets.edit', compact('pet', 'owners', 'breeds'));
    }

    public function update(Request $req, $id)
    {
        $pet = ThuCung::findOrFail($id);
        $req->validate([
            'TenThuCung' => 'required',
            'GiongLoaiID' => 'required|exists:GiongLoaiThuCung,GiongLoaiID',
            'KhachHangID' => 'required|exists:KhachHang,KhachHangID',
            'GioiTinh' => 'required|string',
            'AnhDaiDien' => 'nullable|image|max:2048'
        ]);

        $data = $req->only(['KhachHangID', 'TenThuCung', 'GiongLoaiID', 'NgaySinh', 'MauLong', 'CanNang', 'GhiChu', 'GioiTinh']);
        
        // Handle CanNang: convert empty string to null, and ensure it's a float if provided
        if (isset($data['CanNang']) && $data['CanNang'] === '') {
            $data['CanNang'] = null;
        } elseif (isset($data['CanNang']) && $data['CanNang'] !== null) {
            $data['CanNang'] = (float) $data['CanNang'];
        }
        
        if ($req->hasFile('AnhDaiDien') && $req->file('AnhDaiDien')->isValid()) {
            // delete old avatar if exists (DB stores paths like 'storage/pets/...')
            if ($pet->AnhDaiDienURL && file_exists(public_path($pet->AnhDaiDienURL))) {
                @unlink(public_path($pet->AnhDaiDienURL));
            }

            $file = $req->file('AnhDaiDien');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/pets'), $filename);
            $data['AnhDaiDienURL'] = 'storage/pets/' . $filename;
        }
        $pet->update($data);
        return redirect()->route('admin.pets.index')->with('success', 'Cập nhật thú cưng thành công');
    }

    public function destroy($id)
    {
        ThuCung::destroy($id);
        return redirect()->route('admin.pets.index')->with('success', 'Đã xóa thú cưng');
    }

    /**
     * Show delete confirmation page (use API to delete)
     */
    public function confirmDelete($id)
    {
        $pet = ThuCung::with('khachhang', 'giongloai')->findOrFail($id);
        return view('admin.pets.delete', compact('pet'));
    }
}