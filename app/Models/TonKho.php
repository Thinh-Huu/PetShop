<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TonKho extends Model
{
    protected $table = 'tonkho';
    protected $primaryKey = 'DV_SPID';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['DV_SPID','SoLuongTon','ViTri'];

    public function product() {
        return $this->belongsTo(DichVuSanPham::class, 'DV_SPID', 'DV_SPID');
    }

    // Alias for backward compatibility
    public function dichvu() {
        return $this->product();
    }
}
