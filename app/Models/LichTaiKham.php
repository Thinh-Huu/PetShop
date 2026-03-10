<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LichTaiKham extends Model
{
    protected $table = 'lich_tai_kham';
    protected $primaryKey = 'LichTaiKhamID';

    protected $fillable = [
        'BenhAnID',
        'NgayHen',
        'LyDoTaiKham',
        'TrangThai',
        'GhiChu'
    ];

    protected $casts = [
        'NgayHen' => 'datetime',
    ];

    /**
     * Serialize datetime to ISO 8601 format
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return Carbon::instance($date)->toIso8601String();
    }

    public function benhan()
    {
        return $this->belongsTo(BenhAn::class, 'BenhAnID', 'BenhAnID');
    }
}
