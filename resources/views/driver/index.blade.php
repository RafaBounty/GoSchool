@extends('layouts.app')

@section('title')
@endsection
@section('content')

<h3>Data Driver</h3>

<table class="table">
    <tr>
        <th>Nama</th>
        <th>No HP</th>
        <th>Kendaraan</th>
        <th>Status</th>
    </tr>

    <tr>
        <td>Budi</td>
        <td>08123456789</td>
        <td>Mobil</td>
        <td style="color:green;">Aktif</td>
    </tr>

    <tr>
        <td>Joko</td>
        <td>08987654321</td>
        <td>Mobil</td>
        <td style="color:red;">Tidak Aktif</td>
    </tr>
</table>

@endsection