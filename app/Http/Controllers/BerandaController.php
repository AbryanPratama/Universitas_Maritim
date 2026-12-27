<?php

namespace App\Http\Controllers;

use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $highlightCourses = MaritimeCourse::query()
            ->where('status', '!=', 'Selesai')
            ->orderBy('tanggal_mulai')
            ->limit(3)
            ->get();

        return view('beranda', compact('highlightCourses'));
    }
}
