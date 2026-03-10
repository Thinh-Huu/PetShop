<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ChiTietDonHang extends Model
{
    protected $table = 'chitietdonhang';
    public $incrementing = false;
    protected $primaryKey = null;
    public $timestamps = false;
    protected $fillable = ['DonHangID','DV_SPID','SoLuong','GiaBan','GiamGia'];

    public function product() {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }

    // Alias for backward compatibility
    public function sanpham() {
        return $this->product();
    }

    public function donhang() {
        return $this->belongsTo(DonHang::class, 'DonHangID', 'DonHangID');
    }
}
