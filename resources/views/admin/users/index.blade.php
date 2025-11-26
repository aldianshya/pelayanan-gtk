@extends('layout')

@section('content')
<h3>Kelola Akun Sekolah</h3>
<a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">+ Tambah Akun</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    @foreach ($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>
            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Hapus akun?')" class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
 