<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\KhachHang;
use App\Models\DonHang;
use App\Models\DichVuSanPham;

class DanhGia extends Model
{
    protected $table = 'danhgia';
    protected $primaryKey = 'DanhGiaID';
    public $timestamps = false;
    protected $fillable = ['KhachHangID', 'DV_SPID', 'DonHangID', 'SoSao', 'BinhLuan', 'NgayDanhGia', 'TrangThaiDuyet'];

    public function khachhang()
    {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }

    public function donhang()
    {
        return $this->belongsTo(DonHang::class, 'DonHangID', 'DonHangID');
    }

    public function product()
    {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }

    public function sanpham()
    {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }
}
