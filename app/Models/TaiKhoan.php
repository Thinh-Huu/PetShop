<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class TaiKhoan extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'taikhoan';
    protected $primaryKey = 'TaiKhoanID';
    public $timestamps = false; // schema dùng NgayTao default

    protected $fillable = [
        'Email', 'MatKhauHash', 'SoDienThoai', 'TrangThai', 'email_verified_at', 'remember_token'
    ];

    protected $hidden = [
        'MatKhauHash', 'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // override default password attribute expected by Laravel
    public function getAuthPassword()
    {
        return $this->MatKhauHash;
    }

    public function khachhang()
    {
        return $this->hasOne(KhachHang::class, 'TaiKhoanID', 'TaiKhoanID');
    }

    public function nhanvien()
    {
        return $this->hasOne(NhanVien::class, 'TaiKhoanID', 'TaiKhoanID');
    }

    public function phanquyen()
    {
        return $this->hasOne(PhanQuyen::class, 'TaiKhoanID', 'TaiKhoanID');
    }

    // Many-to-many relationship with VaiTro through PhanQuyen
    public function vaitros()
    {
        return $this->belongsToMany(
            VaiTro::class,      // Related model
            'PhanQuyen',        // Pivot table
            'TaiKhoanID',       // Foreign key on pivot table for this model
            'VaiTroID',         // Foreign key on pivot table for related model
            'TaiKhoanID',       // Local key on this model
            'VaiTroID'          // Local key on related model
        );
    }
}