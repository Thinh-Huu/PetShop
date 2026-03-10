<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VaiTro extends Model
{
    protected $table = 'vaitro';
    protected $primaryKey = 'VaiTroID';
    public $timestamps = false;

    protected $fillable = ['TenVaiTro'];

    public function phanquyen()
    {
        return $this->hasMany(PhanQuyen::class, 'VaiTroID', 'VaiTroID');
    }
}
