@extends('layouts.app')

@section('content')

<h3>Edit Data Anak</h3>

<form>
    <div class="mb-3">
        <label>Nama Anak</label>
        <input type="text" class="form-control" value="Andi">
    </div>

    <div class="mb-3">
        <label>Sekolah</label>
        <input type="text" class="form-control" value="SDN 01">
    </div>

    <button class="btn btn-success">Update</button>
</form>

@endsection