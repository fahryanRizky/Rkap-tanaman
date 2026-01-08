<?php

namespace App\Http\Controllers;

use App\Models\MasterPeriode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function tampil(){
        $tampil = MasterPeriode::all();
        return view('tampilData.periode',['tampil'=> $tampil]);
    }
}
