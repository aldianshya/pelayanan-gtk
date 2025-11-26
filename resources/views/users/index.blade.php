@extends('layout')

@section('content')
<h3>Manajemen Akun Sekolah</h3>
<a href="/admin/users/create" class="btn btn-primary mb-3">+ Buat Akun Baru</a>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    @foreach($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>
            <a href="/admin/users/{{ $u->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
            <a href="/admin/users/{{ $u->id }}/delete" class="btn btn-sm btn-danger"
               onclick="return confirm('Hapus akun ini?')">Hapus</a>
        </td>
    </tr>
    @endforeach

</table>
@endsection
