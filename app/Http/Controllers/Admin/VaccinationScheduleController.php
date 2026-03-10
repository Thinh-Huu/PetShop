<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LichTiemPhong;
use App\Models\ThuCung;
use App\Models\VacXin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VaccinationScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Check if request is from API or Web
        if ($request->expectsJson() || $request->is('api/*')) {
            try {
                $query = LichTiemPhong::with(['thucung.khachhang', 'thucung.giongloai', 'vacxin.dichvu']);

                // Search by pet name or vaccine name
                if ($request->has('search') && $request->search) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->whereHas('thucung', function ($subq) use ($search) {
                            $subq->where('TenThuCung', 'like', '%' . $search . '%');
                        })->orWhereHas('vacxin.dichvu', function ($subq) use ($search) {
                            $subq->where('Ten', 'like', '%' . $search . '%');
                        });
                    });
                }

                // Filter by planned date (exact date) if provided
                if ($request->has('date') && $request->date) {
                    $query->whereDate('NgayTiemDuKien', $request->date);
                }

                // Filter by status if provided
                if ($request->has('status') && $request->status) {
                    $query->where('TrangThai', $request->status);
                }
                // Filter by customer id: schedules for pets owned by a specific customer
                if ($request->has('customer_id') && $request->customer_id) {
                    $customerId = $request->customer_id;
                    $query->whereHas('thucung', function ($q) use ($customerId) {
                        $q->where('KhachHangID', $customerId);
                    });
                }

                $perPage = $request->get('per_page', 15);
                $schedules = $query->orderBy('NgayTiemDuKien', 'desc')->paginate($perPage);

                return response()->json([
                    'success' => true,
                    'message' => 'Lay danh sach lich tiem phong thanh cong',
                    'data' => $schedules
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
                ], 500);
            }
        }

        // Web view
        $query = LichTiemPhong::with(['thucung.khachhang', 'thucung.giongloai', 'vacxin.dichvu']);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('thucung', function ($subq) use ($search) {
                    $subq->where('TenThuCung', 'like', '%' . $search . '%');
                })->orWhereHas('vacxin.dichvu', function ($subq) use ($search) {
                    $subq->where('Ten', 'like', '%' . $search . '%');
                });
            });
        }

        // Web filter support: planned date and status
        if ($request->has('date') && $request->date) {
            $query->whereDate('NgayTiemDuKien', $request->date);
        }
        if ($request->has('status') && $request->status) {
            $query->where('TrangThai', $request->status);
        }
        // Web: filter by customer id to view schedules for a customer's pets
        if ($request->has('customer_id') && $request->customer_id) {
            $customerId = $request->customer_id;
            $query->whereHas('thucung', function ($q) use ($customerId) {
                $q->where('KhachHangID', $customerId);
            });
        }

        $schedules = $query->orderBy('NgayTiemDuKien', 'desc')->paginate(15);
        $pets = ThuCung::with(['khachhang', 'giongloai'])->get();
        $vaccines = VacXin::with('dichvu')->get();

        return view('admin.vaccination_schedules.index', compact('schedules', 'pets', 'vaccines'));
    }

    public function create()
    {
        $pets = ThuCung::with('khachhang')->get();
        $vaccines = VacXin::with('dichvu')->get();

        return view('admin.vaccination_schedules.create', compact('pets', 'vaccines'));
    }

    public function edit($id)
    {
        $schedule = LichTiemPhong::with(['thucung.khachhang', 'thucung.giongloai', 'vacxin.dichvu'])->findOrFail($id);
        $pets = ThuCung::with('khachhang')->get();
        $vaccines = VacXin::with('dichvu')->get();

        return view('admin.vaccination_schedules.edit', compact('schedule', 'pets', 'vaccines'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ThuCungID' => 'required|exists:thucung,ThuCungID',
            'VacXinID' => 'required|exists:vacxin,VacXinID',
            'NgayTiemDuKien' => 'required|date|after_or_equal:today',
            'NgayTiemThucTe' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $today = \Carbon\Carbon::today()->toDateString();
                        $selectedDate = \Carbon\Carbon::parse($value)->toDateString();
                        if ($selectedDate !== $today) {
                            $fail('Ngày tiêm thực tế chỉ có thể là ngày hôm nay.');
                        }
                    }
                },
            ],
            'TrangThai' => 'required|in:Chưa tiêm,Đã tiêm,Đã hủy',
            'GhiChu' => 'nullable|string'
        ], [
            'NgayTiemDuKien.after_or_equal' => 'Ngày tiêm dự kiến không được là ngày quá khứ.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }



        try {
            DB::beginTransaction();

            $schedule = LichTiemPhong::create($request->all());

            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Them lich tiem phong thanh cong',
                    'data' => $schedule->load(['thucung.khachhang', 'thucung.giongloai', 'vacxin.dichvu'])
                ], 201);
            }

            return redirect()->route('admin.vaccination-schedules.index')
                ->with('success', 'Thêm lịch tiêm phòng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Them that bai: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Thêm thất bại: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(string $id)
    {
        try {
            $schedule = LichTiemPhong::with(['thucung', 'vacxin'])->find($id);

            if (!$schedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay lich tiem phong'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lay thong tin lich tiem phong thanh cong',
                'data' => $schedule
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay thong tin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        $schedule = LichTiemPhong::find($id);

        if (!$schedule) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Khong tim thay lich tiem phong'
                ], 404);
            }
            return redirect()->back()->with('error', 'Không tìm thấy lịch tiêm phòng');
        }

        $validator = Validator::make($request->all(), [
            'ThuCungID' => 'required|exists:thucung,ThuCungID',
            'VacXinID' => 'required|exists:vacxin,VacXinID',
            'NgayTiemDuKien' => 'required|date',
            'NgayTiemThucTe' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($schedule) {
                    if ($value) {
                        // Get existing date from database
                        $existingDate = $schedule->NgayTiemThucTe
                            ? \Carbon\Carbon::parse($schedule->NgayTiemThucTe)->toDateString()
                            : null;

                        $newDate = \Carbon\Carbon::parse($value)->toDateString();

                        // If the date is not changing, allow it (keep existing value)
                        if ($existingDate && $existingDate === $newDate) {
                            return;
                        }

                        // If changing to a new date, must be today
                        $today = \Carbon\Carbon::today()->toDateString();
                        if ($newDate !== $today) {
                            $fail('Ngày tiêm thực tế chỉ có thể là ngày hôm nay.');
                        }
                    }
                },
            ],
            'TrangThai' => 'required|in:Chưa tiêm,Đã tiêm,Đã hủy',
            'GhiChu' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {

            $schedule->update($request->all());

            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cap nhat lich tiem phong thanh cong',
                    'data' => $schedule->load(['thucung.khachhang', 'thucung.giongloai', 'vacxin.dichvu'])
                ]);
            }

            return redirect()->route('admin.vaccination-schedules.index')
                ->with('success', 'Cập nhật lịch tiêm phòng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cap nhat that bai: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Cập nhật thất bại: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $schedule = LichTiemPhong::find($id);

            if (!$schedule) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Khong tim thay lich tiem phong'
                    ], 404);
                }
                return redirect()->back()->with('error', 'Không tìm thấy lịch tiêm phòng');
            }

            DB::beginTransaction();
            $schedule->delete();
            DB::commit();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xoa lich tiem phong thanh cong'
                ]);
            }

            return redirect()->route('admin.vaccination-schedules.index')
                ->with('success', 'Xóa lịch tiêm phòng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Xoa that bai: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Xóa thất bại: ' . $e->getMessage());
        }
    }

    public function getByPet($petId)
    {
        try {
            $schedules = LichTiemPhong::with(['vacxin.dichvu'])
                ->where('ThuCungID', $petId)
                ->orderBy('NgayTiemDuKien', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Lay lich tiem phong theo thu cung thanh cong',
                'data' => $schedules
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Loi khi lay danh sach: ' . $e->getMessage()
            ], 500);
        }
    }
}
