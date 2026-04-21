@extends('layouts.app')

@section('content')

<div class="row">

  <!-- Daily Sales -->
  <div class="col-md-6 col-xl-4">
    <div class="card">
      <div class="card-body">
        <h6>Daily Sales</h6>
        <h3>$249.95</h3>
      </div>
    </div>
  </div>

  <!-- Monthly Sales -->
  <div class="col-md-6 col-xl-4">
    <div class="card">
      <div class="card-body">
        <h6>Monthly Sales</h6>
        <h3>$2,942</h3>
      </div>
    </div>
  </div>

  <!-- TABEL -->
  <div class="col-xl-8">
    <div class="card">
      <div class="card-header">
        <h5>Recent Users</h5>
      </div>
      <div class="card-body">
        <table class="table">
          <tr>
            <td>User 1</td>
            <td>Aktif</td>
          </tr>
        </table>
      </div>
    </div>
  </div>

</div>

@endsection