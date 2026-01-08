<?php

namespace App\Http\Controllers;

use App\Models\MasterSubUraian;
use Illuminate\Http\Request;

class SubUraianController extends Controller
{
    public function tampil(){
        $tampil = MasterSubUraian::with('masterUraian')->get();
        return view('tampilData.Suburaian',['tampil'=> $tampil]);
    }
}
