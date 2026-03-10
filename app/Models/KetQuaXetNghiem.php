<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class KetQuaXetNghiem extends Model
{
    protected $table = 'ket_qua_xet_nghiem';
    protected $primaryKey = 'KetQuaXetNghiemID';

    protected $fillable = [
        'BenhAnID',
        'LoaiXetNghiem',
        'KetQua',
        'NgayXetNghiem',
        'FileDinhKem'
    ];

    protected $casts = [
        'NgayXetNghiem' => 'date',
    ];

    /**
     * Serialize date to YYYY-MM-DD format to prevent timezone issues
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return Carbon::instance($date)->format('Y-m-d');
    }

    public function benhan()
    {
        return $this->belongsTo(BenhAn::class, 'BenhAnID', 'BenhAnID');
    }
}
