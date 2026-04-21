@extends('layouts.app')
@section('title')
@endsection
@section('content')

    <h3>Paket Layanan</h3>

    <div class="row">

        <!-- PAKET BULANAN -->
        <div class="col-md-4">
            <div class="card border-primary shadow">

                <div style="position:absolute; top:10px; right:10px;">
                    <span class="badge bg-primary">Terlaris</span>
                </div>

                <div class="card-body text-center">
                    <h4>Paket Bulanan</h4>
                    <h2 style="color:blue;">Rp 300.000</h2>

                    <ul style="text-align:left;">
                        <li>✔️ Antar jemput setiap hari sekolah</li>
                    </ul>

                    <a href="#" class="btn btn-primary mt-3">Pilih Paket</a>
                </div>
            </div>
        </div>

        <!-- PAKET MINGGUAN -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h4>Paket Mingguan</h4>
                    <h2 style="color:blue;">Rp 100.000</h2>

                    <ul style="text-align:left;">
                        <li>✔️ Antar jemput 1 minggu</li>
                    </ul>

                    <a href="/pembayaran" class="btn btn-primary mt-3">Pilih Paket</a>
                </div>
            </div>
        </div>

        <!-- PAKET HARIAN -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h4>Paket Harian</h4>
                    <h2 style="color:blue;">Rp 10.000</h2>

                    <ul style="text-align:left;">
                        <li>✔️ Antar jemput 1 hari</li>
                    </ul>

                    <a href="/pembayaran" class="btn btn-primary mt-3">Pilih Paket</a>
                </div>
            </div>
        </div>

    </div>

@endsection