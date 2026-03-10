<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChiPhi;
use App\Models\NhanVien;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    // Danh sách chi phí
    public function index(Request $request)
    {
        // For web view, just return the view (data loaded via AJAX)
        return view('admin.expenses.index');
    }

    // Form tạo chi phí mới
    public function create()
    {
        $nhanviens = NhanVien::orderBy('HoTen')->get();
        return view('admin.expenses.create', compact('nhanviens'));
    }

    // Lưu chi phí mới
    public function store(Request $request)
    {
        $request->validate([
            'LoaiChiPhi' => 'required|string',
            'TenChiPhi' => 'required|string|max:255',
            'SoTien' => 'required|numeric|min:0',
            'NgayChiPhi' => 'required|date',
            'MoTa' => 'nullable|string',
            'NguoiThucHien' => 'nullable|string|max:255',
            'FileDinhKem' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $data = $request->except('FileDinhKem');

        // Upload file if provided
        if ($request->hasFile('FileDinhKem')) {
            $file = $request->file('FileDinhKem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('expenses', $filename, 'public');
            $data['FileDinhKem'] = $path;
        }

        ChiPhi::create($data);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Thêm chi phí thành công!');
    }

    // Form chỉnh sửa
    public function edit($id)
    {
        $expense = ChiPhi::findOrFail($id);
        $nhanviens = NhanVien::orderBy('HoTen')->get();
        return view('admin.expenses.edit', compact('expense', 'nhanviens'));
    }

    // Cập nhật chi phí
    public function update(Request $request, $id)
    {
        $request->validate([
            'LoaiChiPhi' => 'required|string',
            'TenChiPhi' => 'required|string|max:255',
            'SoTien' => 'required|numeric|min:0',
            'NgayChiPhi' => 'required|date',
            'MoTa' => 'nullable|string',
            'NguoiThucHien' => 'nullable|string|max:255',
            'FileDinhKem' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $expense = ChiPhi::findOrFail($id);
        $data = $request->except('FileDinhKem');

        // Upload new file if provided
        if ($request->hasFile('FileDinhKem')) {
            // Delete old file
            if ($expense->FileDinhKem) {
                Storage::disk('public')->delete($expense->FileDinhKem);
            }
            
            $file = $request->file('FileDinhKem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('expenses', $filename, 'public');
            $data['FileDinhKem'] = $path;
        }

        $expense->update($data);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Cập nhật chi phí thành công!');
    }

    // Xóa chi phí
    public function destroy($id)
    {
        $expense = ChiPhi::findOrFail($id);
        
        // Delete file if exists
        if ($expense->FileDinhKem) {
            Storage::disk('public')->delete($expense->FileDinhKem);
        }
        
        $expense->delete();

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Xóa chi phí thành công!');
    }
}
