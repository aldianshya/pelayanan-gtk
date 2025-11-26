<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LayananController extends Controller
{
    public function indexSekolah()
    {
        $layanans = Layanan::where('user_id', Auth::id())->get();
        return view('sekolah.layanan.index', compact('layanans'));
    }

    public function createSekolah()
    {
        return view('sekolah.layanan.create');
    }

    public function storeSekolah(Request $request)
    {
        $file = $request->file('dokumen_persyaratan')->store('persyaratan');

        Layanan::create([
            'user_id' => Auth::id(),
            'jenis_layanan' => $request->jenis_layanan,
            'dokumen_persyaratan' => $file,
            'keterangan' => $request->keterangan,
        ]);

        // return redirect('/sekolah/layanan')->with('success', 'Pengajuan dikirim!');
        return redirect()->route('sekolah.layanan.index')->with('success', 'Layanan Berhasil Diajukan');

    }

    // ===================== ADMIN =====================

    public function indexAdmin()
    {
        $layanan = Layanan::with('user')->get();
        return view('admin.layanan.index', compact('layanan'));
    }

    public function proses($id)
    {
        $layanan = Layanan::find($id);
        return view('admin.layanan.proses', compact('layanan'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $layanan = Layanan::find($id);

        $data = [
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('dokumen_hasil')) {
            $data['dokumen_hasil'] = $request->file('dokumen_hasil')->store('hasil');
        }

        $layanan->update($data);

        return redirect('/admin/layanan')->with('success', 'Layanan berhasil diproses!');
    }
    public function show($id)
    {
        $data = Layanan::findOrFail($id);
        return view('admin.layanan.show', compact('data'));
    }

    public function approve($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->status = 'diproses';
        $layanan->save();

        // return back()->with('success', 'Layanan disetujui');
        return redirect()->route('admin.layanan.index')->with('success', 'Layanan diproses');
    }

    public function reject($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->status = 'ditolak';
        $layanan->save();

        return back()->with('success', 'Layanan ditolak');
    }

    public function uploadHasil(Request $request, $id)
    {
        $request->validate([
            'dokumen_hasil' => 'required|mimes:pdf',
        ]);

        $layanan = Layanan::findOrFail($id);

        // Simpan file
        $path = $request->file('dokumen_hasil')->store('dokumen_hasil', 'public');

        // Update kolom dokumen_hasil
        $layanan->dokumen_hasil = $path;
        $layanan->save();
        $layanan = Layanan::findOrFail($id);
        $layanan->status = 'selesai';
        $layanan->save();

        return redirect()->route('admin.layanan.index')->with('success', 'Dokumen hasil berhasil diupload!');
    }
}
