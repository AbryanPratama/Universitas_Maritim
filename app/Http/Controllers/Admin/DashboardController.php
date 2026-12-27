<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $courses = MaritimeCourse::query()->orderBy('tanggal_mulai')->get();

        $statistik = [
            'total_jadwal' => $courses->count(),
            'total_kuota' => $courses->sum('kuota_maksimal'),
            'total_peserta' => $courses->sum('peserta_terdaftar'),
            'sisa_kursi' => $courses->sum(fn (MaritimeCourse $course) => $course->sisa_kursi),
            'terjadwal' => $courses->where('status', 'Terjadwal')->count(),
            'berlangsung' => $courses->where('status', 'Berlangsung')->count(),
            'selesai' => $courses->where('status', 'Selesai')->count(),
        ];

        $jadwalTerdekat = $courses->where('status', '!=', 'Selesai')->take(5)->values();

        return view('admin.dashboard', compact('statistik', 'jadwalTerdekat'));
    }
}
