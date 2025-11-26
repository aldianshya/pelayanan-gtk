@extends('layout')

@section('content')
    <h3>Daftar Pengajuan Layanan</h3>

    <table class="table table-bordered">
        <tr>
            <th>Sekolah</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach ($layanan as $l)
            <tr>
                <td>{{ $l->user->name }}</td>
                <td>{{ $l->jenis_layanan }}</td>
                <td>{{ $l->status }}</td>
                <td>
                    <a href="{{ route('admin.layanan.show', $l->id) }}" class="btn btn-info btn-sm">Detail</a>
                </td>
            </tr>
        @endforeach
    </table>

@endsection
