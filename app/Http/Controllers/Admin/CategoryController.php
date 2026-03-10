<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoaiDichVu;

class CategoryController extends Controller
{
    public function index(Request $req)
    {
        // Return empty view, data will be loaded via API
        return view('admin.categories.index');
    }

    public function create() 
    { 
        return view('admin.categories.create'); 
    }
    
    public function store(Request $req)
    {
        $req->validate(['TenLoai'=>'required|unique:LoaiDichVu,TenLoai']);
        LoaiDichVu::create($req->only('TenLoai','MoTa'));
        return redirect()->route('admin.categories.index')->with('success','Tạo danh mục thành công');
    }
    
    public function edit($id)
    { 
        $category = LoaiDichVu::with('dichvus')->findOrFail($id); 
        return view('admin.categories.edit', compact('category')); 
    }
    
    public function update(Request $req, $id)
    { 
        $category = LoaiDichVu::findOrFail($id); 
        $req->validate(['TenLoai' => 'required']);
        $category->update($req->only('TenLoai','MoTa')); 
        return redirect()->route('admin.categories.index')->with('success','Cập nhật danh mục thành công'); 
    }
    
    public function destroy($id)
    { 
        LoaiDichVu::destroy($id); 
        return redirect()->route('admin.categories.index')->with('success','Xóa danh mục thành công'); 
    }
}