<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BenhAn extends Model
{
    protected $table = 'benh_an';
    protected $primaryKey = 'BenhAnID';

    protected $fillable = [
        'ThuCungID',
        'NhanVienID',
        'NgayKham',
        'TrieuChung',
        'ChanDoanSoBo',
        'LoiDanBacSi',
        'TrangThai'
    ];

    protected $casts = [
        'NgayKham' => 'date',
    ];

    /**
     * Serialize date to YYYY-MM-DD format to prevent timezone issues
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return Carbon::instance($date)->format('Y-m-d');
    }

    public function thucung()
    {
        return $this->belongsTo(ThuCung::class, 'ThuCungID', 'ThuCungID');
    }

    public function nhanvien()
    {
        return $this->belongsTo(NhanVien::class, 'NhanVienID', 'NhanVienID');
    }

    public function chuandoan()
    {
        return $this->hasMany(ChuanDoan::class, 'BenhAnID', 'BenhAnID');
    }

    public function donthuoc()
    {
        return $this->hasMany(DonThuoc::class, 'BenhAnID', 'BenhAnID');
    }

    public function ketquaxetnghiem()
    {
        return $this->hasMany(KetQuaXetNghiem::class, 'BenhAnID', 'BenhAnID');
    }

    public function lichtaikham()
    {
        return $this->hasMany(LichTaiKham::class, 'BenhAnID', 'BenhAnID');
    }
}
