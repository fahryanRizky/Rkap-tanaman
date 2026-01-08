<?php

namespace App\Http\Controllers;

use App\Models\MasterSatuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function tampil(){
        $tampil = MasterSatuan::with('masterTransaksi','masterData')->get();
        return view('tampilData.satuan',['tampil'=> $tampil]);
    }
}
