@extends('navside.navbar')
@section('title','Data Satuan')
    @section('content')
<div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Satuan</th>
                <th>Satuan</th>
                <th>ID Master Data</th>
                <th>Keterangan Transaksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($tampil as $tampil)
            <tr>
                <td>{{ $tampil->id }}</td>
                <td>{{ $tampil->satuan }}</td>
                <td>{{ $tampil->masterData->master_data }}</td>
                <td>{{ $tampil->masterTransaksi->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection