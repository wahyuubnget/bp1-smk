<h2 align="center">
    RAPOR SISWA
</h2>

<table
    border="1"
    width="100%"
    cellpadding="5"
    cellspacing="0">

<tr>
    <th>No</th>
    <th>Mapel</th>
    <th>S1</th>
    <th>S2</th>
    <th>S3</th>
    <th>PSTS</th>
    <th>PSAT</th>
</tr>

@foreach($rapor as $r)

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $r->mapel->nm_mapel }}</td>
    <td>{{ $r->sumatif1 }}</td>
    <td>{{ $r->sumatif2 }}</td>
    <td>{{ $r->sumatif3 }}</td>
    <td>{{ $r->psts }}</td>
    <td>{{ $r->psat }}</td>
</tr>

@endforeach

</table>