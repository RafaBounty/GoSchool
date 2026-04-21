@extends('layouts.app')
@section('title')
@endsection
@section('content')

<h3>Data Anak</h3>

<a href="/anak/create" class="btn btn-primary">+ Tambah Anak</a>

<table class="table mt-3">
    <tr>
        <th>Nama</th>
        <th>Sekolah</th>
        <th>Aksi</th>
    </tr>

    <tr>
        <td>Andi</td>
        <td>SDN 01</td>
        <td>
            <a href="/anak/edit" class="btn btn-warning btn-sm">Edit</a>

            <button onclick="hapusData()" class="btn btn-danger btn-sm">
                Delete
            </button>
        </td>
    </tr>
</table>

<script>
function hapusData() {
    if(confirm("Yakin mau hapus data?")) {
        alert("Data berhasil dihapus (dummy)");
    }
}
</script>

@endsection