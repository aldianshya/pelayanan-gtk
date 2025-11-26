@extends('layout')

@section('content')
<h3>Ajukan Layanan</h3>

<form method="POST" action="/sekolah/layanan" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Jenis Layanan</label>
        <select name="jenis_layanan" class="form-control">
            <option>Legalisir</option>
            <option>Surat Rekomendasi</option>
            <option>Mutasi</option>
            <option>Data GTK</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Keterangan (Opsional)</label>
        <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan keterangan tambahan..."></textarea>
    </div>

    <div class="mb-3">
        <label>Upload Dokumen Persyaratan (PDF)</label>
        <input type="file" name="dokumen_persyaratan" class="form-control" required>
    </div>

    <button class="btn btn-primary">Kirim</button>
</form>
@endsection
