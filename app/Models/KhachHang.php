<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KhachHang extends Model
{
    protected $table = 'khachhang';
    protected $primaryKey = 'KhachHangID';
    public $timestamps = false;
    // Allow updating phone on KhachHang (some records store phone here)
    protected $fillable = ['TaiKhoanID','HoTen','DiaChiGiaoHang','SoDienThoai'];

    public function taikhoan(){
        return $this->belongsTo(TaiKhoan::class,'TaiKhoanID','TaiKhoanID');
    }

    public function thucungs(){
        return $this->hasMany(ThuCung::class, 'KhachHangID', 'KhachHangID');
    }

    public function donhangs(){
        return $this->hasMany(DonHang::class, 'KhachHangID', 'KhachHangID');
    }

    // Appointments (DatLich) relation - allows eager loading 'datlich' used by admin APIs
    public function datlich(){
        return $this->hasMany(\App\Models\DatLich::class, 'KhachHangID', 'KhachHangID');
    }
}
