<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KhachHang;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $req)
    {
        // API will handle data loading
        return view('admin.customers.index');
    }

    public function show($id)
    {
        $customer = KhachHang::with('thucungs', 'donhangs')->findOrFail($id);
        return view('admin.customers.show', compact('customer'));
    }

    public function destroy($id)
    {
        KhachHang::destroy($id);
        return back()->with('success', 'Đã xóa khách hàng');
    }
}