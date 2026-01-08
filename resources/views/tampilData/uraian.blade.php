@extends('navside.navbar')
@section('title','data uraian')
@section('content')

<div>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Uraian</th>
                <th>WBS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tampil as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->uraian }}</td>
                    <td>{{ $item->wbs }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    

</div>

@endsection
