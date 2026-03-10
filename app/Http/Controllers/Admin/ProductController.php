<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DichVuSanPham;
use App\Models\LoaiDichVu;
use App\Models\TonKho;
use App\Models\VacXin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $req)
    {
        // Return empty view, data will be loaded via API
        return view('admin.products.index');
    }

    public function create()
    {
        $categories = LoaiDichVu::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $req)
    {
        // Check if this is a vaccine product
        $category = LoaiDichVu::find($req->LoaiDV_SPID);
        $isVaccine = $category && (
            stripos($category->TenLoai, 'vaccine') !== false || 
            stripos($category->TenLoai, 'vac') !== false ||
            stripos($category->TenLoai, 'tiêm') !== false
        );

        $validationRules = [
            'LoaiHinh' => 'required|in:San pham,Dich vu',
            'Ten' => 'required',
            'GiaBan' => 'required|numeric',
            'LoaiDV_SPID' => 'required|exists:LoaiDichVu,LoaiDV_SPID',
        ];

        // Add vaccine validation if needed
        if ($isVaccine) {
            $validationRules['NuocSanXuat'] = 'required|string|max:100';
            $validationRules['ThoiHanSuDung'] = 'required|date|after:today';
        }

        $req->validate($validationRules);

        // Convert LoaiHinh string to int (1: Dịch vụ, 2: Sản phẩm)
        $loaiHinhInt = $req->LoaiHinh == 'Dich vu' ? 1 : 2;
        
        // Tự động tạo mã sản phẩm/dịch vụ
        $prefix = $req->LoaiHinh == 'San pham' ? 'SP' : 'DV';
        $lastProduct = DichVuSanPham::where('MaDV_SP', 'like', $prefix . '%')
            ->orderBy('DV_SPID', 'desc')
            ->first();
        
        if ($lastProduct) {
            $lastNumber = (int) substr($lastProduct->MaDV_SP, 2);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        $maDV_SP = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        $data = $req->only('Ten', 'MoTa', 'GiaBan', 'LoaiDV_SPID');
        $data['MaDV_SP'] = $maDV_SP;
        $data['LoaiHinh'] = $loaiHinhInt;
        
        if ($req->hasFile('HinhAnh')) {
            $file = $req->file('HinhAnh');
            
            // Determine prefix for filename based on type and category
            $filePrefix = 'sp_'; // default for products
            if ($loaiHinhInt === 1) {
                // It's a service
                $filePrefix = 'dv_';
                if ($isVaccine) {
                    $filePrefix = 'vc_';
                }
            }
            
            $filename = $filePrefix . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('', $filename, 'public');
            $data['HinhAnhURL'] = $filename;
        }

        $product = DichVuSanPham::create($data);

        TonKho::create([
            'DV_SPID' => $product->DV_SPID, 
            'SoLuongTon' => $req->SoLuongTon ?? 0
        ]);

        // If this is a vaccine, also create vaccine record
        if ($isVaccine && $req->filled('NuocSanXuat') && $req->filled('ThoiHanSuDung')) {
            VacXin::create([
                'DV_SPID' => $product->DV_SPID,
                'NuocSanXuat' => $req->NuocSanXuat,
                'ThoiHanSuDung' => $req->ThoiHanSuDung
            ]);
            
            return redirect()->route('admin.products.index')->with('success', 'Đã thêm vaccine (Mã: ' . $maDV_SP . ')');
        }

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm sản phẩm/dịch vụ (Mã: ' . $maDV_SP . ')');
    }

    public function edit($id)
    {
        $product = DichVuSanPham::with('tonkho')->findOrFail($id);
        $categories = LoaiDichVu::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $req, $id)
    {
        $product = DichVuSanPham::findOrFail($id);
        
        // Check if this is a vaccine product
        $category = LoaiDichVu::find($req->LoaiDV_SPID ?? $product->LoaiDV_SPID);
        $isVaccine = $category && (
            stripos($category->TenLoai, 'vaccine') !== false || 
            stripos($category->TenLoai, 'vac') !== false ||
            stripos($category->TenLoai, 'tiêm') !== false
        );
        
        $req->validate([
            'LoaiHinh' => 'required|in:San pham,Dich vu',
            'Ten' => 'required',
            'GiaBan' => 'required|numeric',
            'LoaiDV_SPID' => 'required|exists:LoaiDichVu,LoaiDV_SPID',
        ]);
        
        // Convert LoaiHinh string to int (1: Dịch vụ, 2: Sản phẩm)
        $loaiHinhInt = $req->LoaiHinh == 'Dich vu' ? 1 : 2;
        
        $data = $req->only('Ten', 'MoTa', 'GiaBan', 'LoaiDV_SPID');
        $data['LoaiHinh'] = $loaiHinhInt;
        
        // Handle image removal
        if ($req->has('remove_image') && $req->remove_image == '1') {
            // Delete old file if exists
            if ($product->HinhAnhURL) {
                try {
                    Storage::disk('public')->delete($product->HinhAnhURL);
                } catch (\Exception $e) {
                    // ignore deletion errors
                }
            }
            $data['HinhAnhURL'] = null;
        } elseif ($req->hasFile('HinhAnh')) {
            // Delete old file if exists
            if ($product->HinhAnhURL) {
                try {
                    Storage::disk('public')->delete($product->HinhAnhURL);
                } catch (\Exception $e) {
                    // ignore deletion errors
                }
            }
            
            $file = $req->file('HinhAnh');
            
            // Determine prefix for filename based on type and category
            $filePrefix = 'sp_'; // default for products
            if ($loaiHinhInt === 1) {
                // It's a service
                $filePrefix = 'dv_';
                if ($isVaccine) {
                    $filePrefix = 'vc_';
                }
            }
            
            $filename = $filePrefix . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('', $filename, 'public');
            $data['HinhAnhURL'] = $filename;
        }

        $product->update($data);

        if ($req->has('SoLuongTon')) {
            $product->tonkho()->updateOrCreate(
                ['DV_SPID' => $product->DV_SPID], 
                ['SoLuongTon' => $req->SoLuongTon]
            );
        }

        return redirect()->route('admin.products.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        $product = DichVuSanPham::findOrFail($id);
        
        // Delete associated image file if exists
        if ($product->HinhAnhURL) {
            try {
                Storage::disk('public')->delete($product->HinhAnhURL);
            } catch (\Exception $e) {
                // ignore deletion errors
            }
        }
        
        $product->delete();
        return back()->with('success', 'Đã xóa sản phẩm/dịch vụ');
    }
}