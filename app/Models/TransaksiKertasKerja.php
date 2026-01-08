<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransaksiKertasKerja extends Model
{
    use HasFactory;

    protected $table = 'transaksi_kertas_kerja';
    protected $fillable = ['id_master_satuan', 'plant', 'id_periode', 'value', 'created_at'];

    public function masterSatuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'id_master_satuan');
    }

    public function masterPlant()
    {
        return $this->belongsTo(MasterPlant::class, 'plant');
    }

    public function masterPeriode()
    {
        return $this->belongsTo(MasterPeriode::class, 'id_periode');
    }
}
