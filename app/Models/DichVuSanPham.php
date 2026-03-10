<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DichVuSanPham extends Model
{
    protected $table = 'dichvu_sanpham';
    protected $primaryKey = 'DV_SPID';
    public $timestamps = false;
    protected $fillable = ['MaDV_SP','LoaiDV_SPID','Ten','MoTa','GiaBan','DonViTinh','LoaiHinh','HinhAnhURL'];

    public function loaidichvu(){
        return $this->belongsTo(LoaiDichVu::class,'LoaiDV_SPID','LoaiDV_SPID');
    }

    // Alias for loaidichvu (used in views)
    public function loai(){
        return $this->loaidichvu();
    }

    public function danhgias(){
        return $this->hasMany(DanhGia::class,'DV_SPID','DV_SPID');
    }

    public function tonkho() {
        return $this->hasOne(TonKho::class, 'DV_SPID', 'DV_SPID');
    }

    public function vacxin() {
        return $this->hasOne(VacXin::class, 'DV_SPID', 'DV_SPID');
    }

    public function khuyenmais() {
        return $this->belongsToMany(KhuyenMai::class, 'apdungkhuyenmai', 'DV_SPID', 'KhuyenMaiID')->withTimestamps();
    }
}