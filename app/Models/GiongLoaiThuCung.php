<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GiongLoaiThuCung extends Model
{
    protected $table = 'giongloaithucung';
    protected $primaryKey = 'GiongLoaiID';
    public $timestamps = false;
    
    protected $fillable = [
        'TenGiongLoai',
        'LoaiThuCung'
    ];

    public function thucung() {
        return $this->hasMany(ThuCung::class, 'GiongLoaiID', 'GiongLoaiID');
    }
}
