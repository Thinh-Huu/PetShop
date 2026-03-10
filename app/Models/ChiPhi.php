<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiPhi extends Model
{
    protected $table = 'chi_phi';
    protected $primaryKey = 'ChiPhiID';

    protected $fillable = [
        'NhanVienID',
        'LoaiChiPhi',
        'TenChiPhi',
        'SoTien',
        'NgayChiPhi',
        'MoTa',
        'NguoiThucHien',
        'FileDinhKem'
    ];

    protected $casts = [
        'NgayChiPhi' => 'date',
        'SoTien' => 'decimal:2'
    ];

    public function nhanvien()
    {
        return $this->belongsTo(NhanVien::class, 'NhanVienID', 'NhanVienID');
    }
}
