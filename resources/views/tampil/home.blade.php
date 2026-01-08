@extends('navside.navbar')
@section('title', 'home')
    @section('content')

    @if(Auth::user()->can_inh1ut == 1)
    <h1>Selamat datang, Petugas Kebun</h1>
    @elseif(Auth::user()->can_inh1ut == 2)
    <h1>Selamat datang, Petugas Tanaman</h1>
    @else
    <h1>Selamat datang, di Sistem RKAP Tanaman</h1>
@endif
@endsection