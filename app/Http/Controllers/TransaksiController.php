<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function tampil(){
        $tampil = Transaksi::with('masterUraian','masterSubUraian')->get();
        return view('tampilData.transaksi',['tampil' => $tampil]);
    }

}
