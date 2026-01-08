@extends('navside.navbar')
@section('title','Data Sub Uraian')
    @section('content')
<div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>id master uraian</th>
                <th>sub uraian</th>
            </tr>
        </thead>
        @foreach ($tampil as $item)
        <tbody>
            <tr>
                <td>{{ $item -> masterUraian -> uraian }}</td>
                <td>{{ $item -> sub_uraian }}</td>
            </tr>
        </tbody>
        @endforeach
    </table>
</div>

@endsection