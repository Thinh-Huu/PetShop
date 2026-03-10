<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonThuoc extends Model
{
    protected $table = 'don_thuoc';
    protected $primaryKey = 'DonThuocID';

    protected $fillable = [
        'BenhAnID',
        'TenThuoc',
        'LieuLuong',
        'CachDung',
        'SoLuong',
        'GhiChu'
    ];

    public function benhan()
    {
        return $this->belongsTo(BenhAn::class, 'BenhAnID', 'BenhAnID');
    }
}
