<?php
// ApDungKhuyenMai.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApDungKhuyenMai extends Model {
    // Matches table name in pet_shop_1.sql
    protected $table = 'apdungkhuyenmai';
    protected $primaryKey = 'ApDungKMID';
    // This table uses AUTO_INCREMENT for ApDungKMID and has timestamps
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = ['KhuyenMaiID','DV_SPID','created_at','updated_at'];
}