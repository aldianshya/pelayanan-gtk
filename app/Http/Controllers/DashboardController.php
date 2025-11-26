<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Layanan;


class DashboardController extends Controller
{
    public function admin()
    {
        // angka ringkas
        $totalPengajuan = Layanan::count();
        $disetujui = Layanan::where('status', 'selesai')->count();
        $ditolak = Layanan::where('status', 'ditolak')->count();

        // contoh data untuk chart per-bulan (6 bulan terakhir)
        $labelBulan = [];
        $jumlahBulan = [];

        $months = now()->subMonths(5)->startOfMonth()->toPeriod('1 month')->toArray(); // jika pakai CarbonPeriod, atau manual
        // Simpler: ambil 6 bulan dari now
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $labelBulan[] = $m->format('M Y');
            $jumlahBulan[] = Layanan::whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->count();
        }

        return view('dashboard-admin', compact(
            'totalPengajuan',
            'disetujui',
            'ditolak',
            'labelBulan',
            'jumlahBulan'
        ));
    }

    public function sekolah()
    {
        $userId = Auth::id();

        // Total pengajuan milik sekolah ini
        $totalSaya = Layanan::where('user_id', $userId)->count();

        // Total setujui
        $disetujui = Layanan::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        // Total ditolak
        $ditolak = Layanan::where('user_id', $userId)
            ->where('status', 'ditolak')
            ->count();
        $proses = Layanan::where('user_id', $userId)
            ->where('status', 'diproses')
            ->count();

        $labelBulan = [];
        $jumlahBulan = [];

        $months = now()->subMonths(5)->startOfMonth()->toPeriod('1 month')->toArray(); // jika pakai CarbonPeriod, atau manual
        // Simpler: ambil 6 bulan dari now
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $labelBulan[] = $m->format('M Y');
            $jumlahBulan[] = Layanan::whereYear('created_at', $m->year)
                ->whereMonth('created_at', $m->month)
                ->count();
        }

        return view('dashboard-sekolah', compact(
            'totalSaya',
            'disetujui',
            'ditolak',
            'proses',
            'labelBulan',
            'jumlahBulan'
        ));
    }
}
