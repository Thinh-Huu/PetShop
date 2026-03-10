<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DatLich;
use App\Models\DichVuSanPham;
use Illuminate\Support\Facades\Validator;

class AppointmentAPIController extends Controller
{
    /**
     * Get all appointments with pagination and filters
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search', '');
            $status = $request->get('status');
            $type = $request->get('type');
            
            $query = DatLich::with(['khachhang', 'thucung', 'dichvu']);
            
            // Search filter (search customer name or phone in taikhoan)
            if ($search) {
                $query->whereHas('khachhang', function($q) use ($search) {
                    $q->where('HoTen', 'like', "%{$search}%")
                      ->orWhereHas('taikhoan', function($q2) use ($search) {
                          $q2->where('SoDienThoai', 'like', "%{$search}%")
                             ->orWhere('Email', 'like', "%{$search}%");
                      });
                });
            }
            
            // Status filter (correct column is TrangThaiLich)
            if ($status) {
                $query->where('TrangThaiLich', $status);
            }
            
            // Type filter: filter by service product ID via the related dichvu
            // Also handle legacy appointments where `LoaiDatLich` stores the service name
            if ($type) {
                $serviceName = DichVuSanPham::where('DV_SPID', $type)->value('Ten');

                $query->where(function($q) use ($type, $serviceName) {
                    $q->whereHas('dichvu', function($q2) use ($type) {
                        $q2->where('DV_SPID', $type);
                    });

                    if ($serviceName) {
                        $q->orWhere('LoaiDatLich', $serviceName);
                    }
                });
            }
            
            // Order by the appointment datetime column that exists in the table
            $appointments = $query->orderBy('ThoiGianHen', 'desc')
                                 ->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'data' => $appointments->items(),
                'pagination' => [
                    'current_page' => $appointments->currentPage(),
                    'last_page' => $appointments->lastPage(),
                    'per_page' => $appointments->perPage(),
                    'total' => $appointments->total(),
                    'from' => $appointments->firstItem(),
                    'to' => $appointments->lastItem()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get appointment by ID
     */
    public function show($id)
    {
        try {
            $appointment = DatLich::with(['khachhang', 'thucung', 'dichvu'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $appointment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }
    }

    /**
     * Update appointment status
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'TrangThaiLich' => 'required|in:Chờ xác nhận,Đã xác nhận,Hoàn thành,Đã hủy'
        ], [
            'TrangThaiLich.required' => 'Trạng thái là bắt buộc',
            'TrangThaiLich.in' => 'Trạng thái không hợp lệ'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $appointment = DatLich::findOrFail($id);
            $appointment->TrangThaiLich = $request->TrangThaiLich;
            $appointment->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật trạng thái',
                'data' => $appointment
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật trạng thái'
            ], 500);
        }
    }

    /**
     * Delete appointment
     */
    public function destroy($id)
    {
        try {
            $appointment = DatLich::findOrFail($id);
            $appointment->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa lịch hẹn'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa lịch hẹn'
            ], 500);
        }
    }

    /**
     * Get statistics
     */
    public function getStatistics()
    {
        try {
            $total = DatLich::count();
            $pending = DatLich::where('TrangThaiLich', 'Chờ xác nhận')->count();
            $confirmed = DatLich::where('TrangThaiLich', 'Đã xác nhận')->count();
            $completed = DatLich::where('TrangThaiLich', 'Hoàn thành')->count();
            $cancelled = DatLich::where('TrangThaiLich', 'Đã hủy')->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'pending' => $pending,
                    'confirmed' => $confirmed,
                    'completed' => $completed,
                    'cancelled' => $cancelled
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
