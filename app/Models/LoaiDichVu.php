<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LoaiDichVu extends Model
{
    protected $table = 'loaidichvu';
    protected $primaryKey = 'LoaiDV_SPID';
    public $timestamps = false;
    protected $fillable = ['TenLoai','MoTa'];

    public function dichvus() {
        return $this->hasMany(DichVuSanPham::class, 'LoaiDV_SPID', 'LoaiDV_SPID');
    }
}
