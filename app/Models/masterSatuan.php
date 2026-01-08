<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSatuan extends Model
{
    use HasFactory;

    protected $table = 'master_satuan';
    protected $fillable = ['id_master_table_transaksi', 'id_master_data', 'satuan', 'created_at'];

    public function masterData()
    {
        return $this->belongsTo(MasterData::class, 'id_master_data');
    }

    public function masterTransaksi()
{
    return $this->belongsTo(Transaksi::class, 'id_master_table_transaksi');
}

}
