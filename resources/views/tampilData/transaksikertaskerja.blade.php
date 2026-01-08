<div>
    @foreach ($tampil as $item)
    <tr>
        <td>{{ $item->masterSatuan->satuan}}</td>
        <td>{{ $item->masterPeriode->periode}}</td>
    </tr>
@endforeach
</div>
