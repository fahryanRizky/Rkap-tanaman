<?php

namespace App\Http\Controllers;

use App\Models\MasterPlant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function tampil(){
        $tampil = MasterPlant::all();
        return view('tampil.kebun',['tampil' => $tampil]);
    }
}
