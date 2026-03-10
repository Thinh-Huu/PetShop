<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LichTiemPhong extends Model
{
    protected $table = 'lichtiemphong';
    protected $primaryKey = 'LichTiemID';
    public $timestamps = false;
    
    protected $fillable = [
        'ThuCungID',
        'VacXinID',
        'NgayTiemDuKien',
        'NgayTiemThucTe',
        'TrangThai',
        'GhiChu'
    ];

    protected $casts = [
        'NgayTiemDuKien' => 'date',
        'NgayTiemThucTe' => 'date',
    ];

    /**
     * Serialize date to YYYY-MM-DD format to avoid timezone issues
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d');
    }

    public function thucung()
    {
        return $this->belongsTo(ThuCung::class, 'ThuCungID', 'ThuCungID');
    }

    public function vacxin()
    {
        return $this->belongsTo(VacXin::class, 'VacXinID', 'VacXinID');
    }
}
