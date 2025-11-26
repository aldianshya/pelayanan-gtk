@extends('layout')

@section('content')
<h3>Edit Akun Sekolah</h3>

<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" value="{{ $user->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Password (biarkan kosong jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
