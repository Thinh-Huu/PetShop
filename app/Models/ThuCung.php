<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\GiongLoaiThuCung;

class ThuCung extends Model
{
    protected $table = 'thucung';
    protected $primaryKey = 'ThuCungID';
    public $timestamps = false;

    protected $fillable = [
        'KhachHangID',
        'TenThuCung',
        'GiongLoaiID',
        'NgaySinh',
        'MauLong',
        'CanNang',
        'GioiTinh',
        'GhiChu',
        // Column renamed from Avatar to AnhDaiDienURL
        'AnhDaiDienURL'
    ];

    protected $casts = [
        'NgaySinh' => 'date',
        'CanNang' => 'float',
    ];

    /**
     * Serialize date to YYYY-MM-DD format to avoid timezone issues
     * When Laravel serializes Carbon date to JSON, it includes timezone which can cause
     * date to shift by one day when parsed in different timezones (e.g., UTC+7)
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d');
    }

    public function khachhang()
    {
        return $this->belongsTo(KhachHang::class, 'KhachHangID', 'KhachHangID');
    }

    public function giongloai()
    {
        return $this->belongsTo(GiongLoaiThuCung::class, 'GiongLoaiID', 'GiongLoaiID');
    }

    public function benhan()
    {
        return $this->hasMany(BenhAn::class, 'ThuCungID', 'ThuCungID');
    }

    /**
     * Vaccination schedules for this pet (lichtiemphong table)
     */
    public function lichtiemphong()
    {
        return $this->hasMany(LichTiemPhong::class, 'ThuCungID', 'ThuCungID');
    }

    /**
     * Booked appointments (datlich) for this pet
     */
    public function datlichtiem()
    {
        return $this->hasMany(DatLich::class, 'ThuCungID', 'ThuCungID');
    }
}
