@extends('layout')

@section('content')
<h3>Edit Akun Sekolah</h3>

<form method="POST" action="/admin/users/{{ $user->id }}">
    @csrf

    <div class="mb-3">
        <label>Nama Sekolah</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
    </div>

    <button class="btn btn-success">Update</button>
</form>
@endsection
