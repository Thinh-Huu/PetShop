<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanQuyen extends Model
{
    protected $table = 'phanquyen';
    protected $primaryKey = 'TaiKhoanID'; // Đây là composite key nhưng Laravel dùng TaiKhoanID làm primary
    public $incrementing = false; // Không auto increment
    public $timestamps = false;

    protected $fillable = ['TaiKhoanID', 'VaiTroID'];

    public function taikhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'TaiKhoanID', 'TaiKhoanID');
    }

    public function vaitro()
    {
        return $this->belongsTo(VaiTro::class, 'VaiTroID', 'VaiTroID');
    }
}
