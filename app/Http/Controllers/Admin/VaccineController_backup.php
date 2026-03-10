<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VacXin;
use App\Models\DichVuSanPham;
use Illuminate\Http\Request;

class VaccineController extends Controller
{
    public function index()
    {
        $vaccines = VacXin::with('dichvu')->paginate(15);
        return view('admin.vaccines.index', compact('vaccines'));
    }

    public function create()
    {
        $services = DichVuSanPham::where('LoaiHinh', 1)->get();
        return view('admin.vaccines.create', compact('services'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'DV_SPID' => 'required|exists:DichVu_SanPham,DV_SPID',
            'NuocSanXuat' => 'required',
            'ThoiHanSuDung' => 'required|date',
        ]);

        VacXin::create($req->all());
        return redirect()->route('admin.vaccines.index')->with('success', 'ThÃªm vaccine thÃ nh cÃ´ng');
    }

    public function edit($id)
    {
        $vaccine = VacXin::findOrFail($id);
        $services = DichVuSanPham::where('LoaiHinh', 1)->get();
        return view('admin.vaccines.edit', compact('vaccine', 'services'));
    }

    public function update(Request $req, $id)
    {
        $vaccine = VacXin::findOrFail($id);
        $vaccine->update($req->all());
        return back()->with('success', 'Cáº­p nháº­t thÃ nh cÃ´ng');
    }

    public function destroy($id)
    {
        VacXin::destroy($id);
        return back()->with('success', 'ÄÃ£ xÃ³a vaccine');
    }

    /**
     * Hiá»ƒn thá»‹ danh sÃ¡ch vaccine sáº¯p háº¿t háº¡n
     */
    public function expiringSoon(Request $request)
    {
        // Máº·c Ä‘á»‹nh cáº£nh bÃ¡o trÆ°á»›c 3 thÃ¡ng
        $monthsBefore = $request->get('months', 3);
        $threshold = now()->addMonths($monthsBefore);
        
        $vaccines = VacXin::with('dichvu')
            ->where('ThoiHanSuDung', '<=', $threshold)
            ->where('ThoiHanSuDung', '>=', now())
            ->orderBy('ThoiHanSuDung')
            ->get();

        // Äáº¿m sá»‘ lÆ°á»£ng vaccine Ä‘Ã£ háº¿t háº¡n
        $expiredCount = VacXin::where('ThoiHanSuDung', '<', now())->count();
        
        if ($request->expectsJson()) {
            return response()->json([
                'vaccines' => $vaccines,
                'expired_count' => $expiredCount,
                'expiring_count' => $vaccines->count()
            ]);
        }
        
        return view('admin.vaccines.expiring', compact('vaccines', 'expiredCount', 'monthsBefore'));
    }

    /**
     * Hiá»ƒn thá»‹ danh sÃ¡ch vaccine Ä‘Ã£ háº¿t háº¡n
     */
    public function expired()
    {
        $vaccines = VacXin::with('dichvu')
            ->where('ThoiHanSuDung', '<', now())
            ->orderBy('ThoiHanSuDung', 'desc')
            ->paginate(15);
        
        if (request()->expectsJson()) {
            return response()->json($vaccines);
        }
        
        return view('admin.vaccines.expired', compact('vaccines'));
    }
}
