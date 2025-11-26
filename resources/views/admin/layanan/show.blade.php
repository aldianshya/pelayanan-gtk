@extends('layout')

@section('content')
    <h3>Detail Pengajuan Layanan</h3>

    <p><strong>Sekolah:</strong> {{ $data->user->name }}</p>
    <p><strong>Jenis Layanan:</strong> {{ $data->jenis_layanan }}</p>
    <p><strong>Keterangan:</strong> {{ $data->keterangan }}</p>
    <p><strong>Status:</strong> {{ $data->status }}</p>

    <hr>

    {{-- <form method="POST" action="{{ route('admin.layanan.approve', $data->id) }}" class="d-inline">
        @csrf
        <button class="btn btn-success">Diproses</button>
    </form>

    <form method="POST" action="{{ route('admin.layanan.reject', $data->id) }}" class="d-inline">
        @csrf
        <button class="btn btn-danger">Tolak</button>
    </form> --}}
    @if ($data->status === 'menunggu')
        <form method="POST" action="{{ route('admin.layanan.approve', $data->id) }}" class="d-inline">
            @csrf
            <button class="btn btn-success">Diproses</button>
        </form>

        <form method="POST" action="{{ route('admin.layanan.reject', $data->id) }}" class="d-inline">
            @csrf
            <button class="btn btn-danger">Tolak</button>
        </form>
    @else
        <span class="badge bg-success">{{ $data->status }}</span>
    @endif


    <hr>

    <h4>Upload Dokumen Hasil</h4>
    {{-- <form method="POST" action="{{ route('admin.layanan.uploadHasil', $data->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Upload Dokumen Hasil (PDF)</label>
            <input type="file" name="dokumen_hasil" class="form-control" required>
        </div>
        <button class="btn btn-primary">Upload & Setujui</button>
    </form> --}}
    @if ($data->status === 'selesai' && $data->dokumen_hasil)
        <div class="mb-3">
            <label>Dokumen Hasil:</label><br>
            <a href="{{ asset('storage/' . $data->dokumen_hasil) }}" target="_blank" class="btn btn-success">
                <i class="bi bi-file-earmark-pdf"></i> Download
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('admin.layanan.uploadHasil', $data->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Upload Dokumen Hasil (PDF)</label>
                <input type="file" name="dokumen_hasil" class="form-control" required>
            </div>
            <button class="btn btn-primary">Upload & Setujui</button>
        </form>
    @endif
@endsection
