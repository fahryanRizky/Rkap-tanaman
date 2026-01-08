@extends('navside.navbar')
@section('title', 'Data Periode')
@section('content')
    
<div>
    <table class="text-center table table-bordered">
        <thead>
            <tr>
                <th>Periode</th>
                <th>Tahun anggaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tampil as $item)
            <tr>
                <td>{{ $item->periode }}</td>
                <td>{{ $item->tahun_anggaran }}</td>
            </tr>
        </tbody>
        @endforeach
    </table>
</div>

@endsection
