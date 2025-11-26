@extends('layout')

@section('content')
<h3>Proses Layanan</h3>

<div class="mb-3">
    <b>Sekolah:</b> {{ $layanan->user->name }}
</div>

<div class="mb-3">
    <b>Jenis Layanan:</b> {{ $layanan->jenis_layanan }}
</div>

<div class="mb-3">
    <b>Dokumen Persyaratan:</b>
    <a href="{{ asset('storage/'.$layanan->dokumen_persyaratan) }}" target="_blank">Download</a>
</div>

<hr>

<form method="POST" action="/admin/layanan/{{ $layanan->id }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Upload Dokumen Hasil (PDF)</label>
        <input type="file" name="dokumen_hasil" class="form-control">
    </div>

    <button class="btn btn-success">Update</button>
</form>
@endsection
