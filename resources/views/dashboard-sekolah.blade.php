@extends('layout')

@section('content')
<h3 class="mb-4">Dashboard Sekolah</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Pengajuan Saya</h6>
                <h3>{{ $totalSaya }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Sedang Diproses</h6>
                <h3>{{ $proses }}</h3>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<div class="card shadow-sm border-0 p-4">
    <h5 class="mb-3">Riwayat Pengajuan</h5>
    <canvas id="chartSekolah"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('chartSekolah').getContext('2d');
var chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labelBulan) !!},
        datasets: [{
            label: 'Pengajuan Saya',
            data: {!! json_encode($jumlahBulan) !!},
            borderWidth: 2,
        }]
    }
});
</script>
@endsection
