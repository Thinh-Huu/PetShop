<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DonHang extends Model
{
    protected $table = 'donhang';
    protected $primaryKey = 'DonHangID';
    public $timestamps = false;
    protected $fillable = ['KhachHangID','NhanVienXuLyID','NgayDat','TongTien','TrangThaiDonHang','PhuongThucTT','DiaChiGiaoHang','GhiChuKhachHang'];

    protected $appends = ['TrangThaiText'];

    // The schema now uses enum string values for TrangThaiDonHang
    // so just return the stored string for display.
    public function getTrangThaiTextAttribute()
    {
        return $this->TrangThaiDonHang ?? 'Không xác định';
    }

    public function chitietdonhang()
    {
        return $this->hasMany(ChiTietDonHang::class, 'DonHangID', 'DonHangID');
    }

    public function thanhtoan()
    {
        return $this->hasOne(ThanhToan::class, 'DonHangID', 'DonHangID');
    }

    public function khachhang() {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }

    public function nhanvienxuly() {
        return $this->belongsTo(NhanVien::class, 'NhanVienXuLyID', 'NhanVienID');
    }
}
