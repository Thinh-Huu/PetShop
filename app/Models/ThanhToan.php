<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
    // The application merged payments into `hoadon` in the SQL dump.
    // Keep ThanhToan model for compatibility but map it to the `hoadon` table.
    protected $table = 'hoadon';
    protected $primaryKey = 'HoaDonID';
    public $timestamps = false;

    protected $fillable = [
        'DonHangID',
        'NgayThanhToan',
        'SoTienTT',
        'HinhThucTT',
        'MaGiaoDichNgoai',
        'FileHoaDonURL'
    ];

    public function donhang()
    {
        return $this->belongsTo(DonHang::class, 'DonHangID', 'DonHangID');
    }

    // Backwards-compatibility accessors for older views that expect the
    // old ThanhToan attribute names (PhuongThucThanhToan, TrangThaiThanhToan)
    public function getPhuongThucThanhToanAttribute()
    {
        return $this->HinhThucTT;
    }

    public function getTrangThaiThanhToanAttribute()
    {
        // If a payment amount exists, consider it paid (1); otherwise 0.
        return $this->SoTienTT && $this->SoTienTT > 0 ? 1 : 0;
    }
}
