<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NhanVien extends Model
{
    protected $table = 'nhanvien';
    protected $primaryKey = 'NhanVienID';
    public $timestamps = false;
    protected $fillable = ['TaiKhoanID','HoTen','DiaChi','NgaySinh'];

    public function taikhoan() {
        return $this->belongsTo(TaiKhoan::class, 'TaiKhoanID', 'TaiKhoanID');
    }

    public function benhan()
    {
        return $this->hasMany(BenhAn::class, 'NhanVienID', 'NhanVienID');
    }
}
