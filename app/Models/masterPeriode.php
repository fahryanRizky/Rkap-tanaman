<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\masterTransaksiKertasKerja;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MasterPeriode extends Model
{
    use HasFactory;

    protected $table = 'master_periode';
    protected $fillable = ['periode', 'tahun_anggaran', 'created_at', 'created_by', 'is_active'];
    public $timestamps = false;

    public function transaksiKertasKerja()
    {
        return $this->hasMany(TransaksiKertasKerja::class, 'id_periode');
    }
}
