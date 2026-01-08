@extends('navside.navbar')
@section('title','Data transaksi')

@section('content')

<div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Uraian</th>
                <th>ID Sub Uraian</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tampil as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->masterUraian->uraian }}</td>
                    <td>{{ $item->masterSubUraian->sub_uraian }}</td>
                    <td>{{ $item->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
</div>
@endsection