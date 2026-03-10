<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\KhachHang;
use App\Models\ThuCung;
use App\Models\DichVuSanPham;
use App\Models\NhanVien;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatLich extends Model
{
    protected $table = 'datlich';
    protected $primaryKey = 'DatLichID';
    public $timestamps = true; // Bật timestamps để sử dụng created_at
    protected $fillable = ['KhachHangID','ThuCungID','DV_SPID','NhanVienID','ThoiGianHen','TrangThaiLich','LoaiDatLich','GhiChu'];

    public function khachhang(): BelongsTo
    {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }

    public function thucung(): BelongsTo
    {
        return $this->belongsTo(ThuCung::class, 'ThuCungID', 'ThuCungID');
    }

    /**
     * The service/product associated with this appointment (optional).
     */
    public function dichvu(): BelongsTo
    {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }

    /**
     * The staff member assigned to this appointment (optional).
     */
    public function nhanvien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'NhanVienID', 'NhanVienID');
    }
}
