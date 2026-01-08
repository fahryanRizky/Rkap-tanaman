<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Models\TransaksiKertasKerja;

class TransaksiKertasKerjaController extends Controller
{
    public function tampil(){
        $tampil = TransaksiKertasKerja::with('masterSatuan')->get();
        return view('tampilData.transaksikertaskerja',['tampil' => $tampil]);
    }
    public function form(){
        $data = TransaksiKertasKerja::with('masterSatuan', 'masterPlant','masterPeriode')->get();
        return view('form.gajiKarpim',['data' => $data]);
    }
}
