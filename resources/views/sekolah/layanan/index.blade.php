@extends('layout')

@section('content')
    <h3>Daftar Pengajuan Layanan</h3>

    <a href="/sekolah/layanan/create" class="btn btn-primary mb-3">+ Ajukan Layanan</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Jenis</th>
                <th>Status</th>
                <th>Dokumen Hasil</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        @foreach ($layanans as $l)
            <tr>
                <td>{{ $l->jenis_layanan }}</td>
                <td>{{ $l->status }}</td>
                <td>
                    @if ($l->dokumen_hasil)
                        <a href="{{ asset('storage/' . $l->dokumen_hasil) }}" target="_blank">Download</a>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $l->keterangan }}</td>
                <td>{{ $l->created_at->format('d/m/Y') }}</td>
            </tr>
        @endforeach

    </table>
@endsection


