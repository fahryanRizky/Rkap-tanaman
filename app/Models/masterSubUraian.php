<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterSubUraian extends Model
{
    use HasFactory;

    protected $table = 'master_sub_uraian';
    protected $fillable = ['id_master_uraian', 'sub_uraian'];

    public function masterUraian()
    {
        return $this->belongsTo(MasterUraian::class, 'id_master_uraian');
    }
}

