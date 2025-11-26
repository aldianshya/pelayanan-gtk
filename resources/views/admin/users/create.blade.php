@extends('layout')

@section('content')
<h3>Buat Akun Sekolah</h3>

<form method="POST" action="{{ route('admin.users.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
