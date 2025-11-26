@extends('layout')

@section('content')
<h3 class="mb-4">Dashboard Admin</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Pengajuan</h6>
                <h3>{{ $totalPengajuan }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Disetujui</h6>
                <h3>{{ $disetujui }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Ditolak</h6>
                <h3>{{ $ditolak }}</h3>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<div class="card shadow-sm border-0 p-4">
    <h5 class="mb-3">Statistik Pengajuan</h5>
    <canvas id="chartLayanan"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
var ctx = document.getElementById('chartLayanan').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($labelBulan) !!},
        datasets: [{
            label: 'Jumlah Pengajuan',
            data: {!! json_encode($jumlahBulan) !!},
            borderWidth: 1
        }]
    }
});
</script>
@endsection
