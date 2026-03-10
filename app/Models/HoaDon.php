<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoaDon extends Model
{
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

    public function thanhtoan()
    {
        // The schema has merged payments into `hoadon` (no ThanhToanID in hoadon).
        // Remove incorrect relation. If a relation to a payment record is needed,
        // use DonHang->thanhtoan() which maps to the `hoadon` table via ThanhToan model.
        return null;
    }
}
