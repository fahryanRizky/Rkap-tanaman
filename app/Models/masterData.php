<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    use HasFactory;

    protected $table = 'master_data';
    protected $fillable = ['master_data'];

    public function Satuan()
    {
        return $this->hasMany(MasterSatuan::class, 'id_master_data');
    }
}
