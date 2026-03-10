<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LichTiemPhongTheoLoai extends Model
{
    // This model previously referenced a table `lichtiemphongtheoloai`.
    // The current SQL dump (`pet_shop_1.sql`) does not include that table.
    // Keep the model but set a conventional table name; if you want strict
    // alignment remove this model or add the corresponding migration.
    protected $table = 'lichtiemphongtheoloai';
    protected $primaryKey = 'LichTiemID';
    public $timestamps = false;
    
    protected $fillable = [
        'GiongLoaiID',
        'VacXinID',
        'ThoiDiemTiem',
        'GhiChu'
    ];

    public function giongloai()
    {
        return $this->belongsTo(GiongLoaiThuCung::class, 'GiongLoaiID', 'GiongLoaiID');
    }

    public function vacxin()
    {
        return $this->belongsTo(VacXin::class, 'VacXinID', 'VacXinID');
    }
}
