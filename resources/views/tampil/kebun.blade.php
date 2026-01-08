@extends('navside.navbar')
@section('title', 'Kertas Kerja')
@section('content')
<div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode kebun</th>
            </tr>
        </thead>
        @foreach ($tampil as $item)
        <tbody>
            <tr>
                <td>{{ $item -> plant }}</td>
            </tr>
        </tbody>
    @endforeach
    </table>
</div>
@endsection