<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VacXin extends Model
{
    protected $table = 'vacxin';
    protected $primaryKey = 'VacXinID'; 
    public $timestamps = false;

    protected $fillable = [
        'DV_SPID',
        'NuocSanXuat',
        'ThoiHanSuDung',
        'NgaySanXuat'
    ];

    public function dichvu() {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }
}
