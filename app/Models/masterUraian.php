<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterUraian extends Model
{
    use HasFactory;

    protected $table = 'master_uraian';
    protected $fillable = ['uraian', 'wbs'];

    public function masterTableTransaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_uraian');
    }

    public function masterSubUraian()
    {
        return $this->hasMany(MasterSubUraian::class, 'id_master_uraian');
    }
}
