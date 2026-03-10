<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ChuanDoan extends Model
{
    protected $table = 'chuan_doan';
    protected $primaryKey = 'ChuanDoanID';

    protected $fillable = [
        'BenhAnID',
        'TenBenh',
        'MoTa',
        'MucDoNghiemTrong',
        'NgayChuanDoan'
    ];

    protected $casts = [
        'NgayChuanDoan' => 'date',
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
