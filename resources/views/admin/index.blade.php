@extends('layout')

@section('content')
<h3>Proses Pengajuan Layanan</h3>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Sekolah</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    @foreach($layanans as $l)
    <tr>
        <td>{{ $l->user->name }}</td>
        <td>{{ $l->jenis_layanan }}</td>
        <td>{{ $l->status }}</td>
        <td>
            <a href="/admin/layanan/{{ $l->id }}" class="btn btn-sm btn-primary">Proses</a>
        </td>
    </tr>
    @endforeach

</table>
@endsection
