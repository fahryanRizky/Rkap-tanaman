<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\masterTransaksiKertasKerja;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MasterPlant extends Model
{
    use HasFactory;

    protected $table = 'master_plant';
    protected $fillable = ['plant'];

    public function users()
    {
        return $this->hasMany(User::class, 'plant');
    }

    public function transaksiKertasKerja()
    {
        return $this->hasMany(masterTransaksiKertasKerja::class, 'plant');
    }
}
