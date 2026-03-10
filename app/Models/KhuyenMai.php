<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KhuyenMai extends Model {
    // use lowercase table name to match SQL dump
    protected $table='khuyenmai';
    protected $primaryKey='KhuyenMaiID';
    public $timestamps=false;
    protected $fillable=['MaKhuyenMai','TenChuongTrinh','PhanTramGiamGia','NgayBatDau','NgayKetThuc','TrangThai','NhanVienID'];
    
    public function nhanvien() {
        return $this->belongsTo(NhanVien::class, 'NhanVienID', 'NhanVienID');
    }
    
    public function sanphams() {
        // pivot table name must match the SQL table `apdungkhuyenmai`
        return $this->belongsToMany(DichVuSanPham::class,'apdungkhuyenmai','KhuyenMaiID','DV_SPID')->withTimestamps();
    }
}
