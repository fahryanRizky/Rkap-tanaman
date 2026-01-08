<?php

namespace App\Http\Controllers;

use App\Models\MasterUraian;

class UraianController extends Controller
{
    public function tampil(){
        $tampil = MasterUraian::all();
        return view('tampilData.uraian',['tampil'=> $tampil]);
    }
}
