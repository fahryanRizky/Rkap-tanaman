<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table    = 'master_table_transaksi';
    protected $fillable = ['id_uraian', 'id_sub_uraian', 'keterangan'];

    public function masterUraian()
    {
        return $this->belongsTo(MasterUraian::class, 'id_uraian');
    }

    public function masterSubUraian()
    {
        return $this->belongsTo(MasterSubUraian::class, 'id_sub_uraian');
    }
    public function masterSatuan()
    {
        return $this->hasMany(MasterSatuan::class, 'id_master_table_transaksi');
    }

}
