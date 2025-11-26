@extends('layout')

@section('content')
<h3>Buat Akun Sekolah</h3>

<form method="POST" action="/admin/users">
    @csrf

    <div class="mb-3">
        <label>Nama Sekolah</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email Login</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Password Awal</label>
        <input type="text" name="password" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection

