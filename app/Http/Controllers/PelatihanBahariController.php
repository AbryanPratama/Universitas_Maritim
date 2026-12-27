<?php

namespace App\Http\Controllers;

use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PelatihanBahariController extends Controller
{
    public function index(Request $request): View
    {
        $courses = MaritimeCourse::query()
            ->orderBy('tanggal_mulai')
            ->get();

        $initialFilters = $request->only(['q', 'kategori', 'status', 'kode']);

        return view('pelatihan-bahari', compact('courses', 'initialFilters'));
    }
}
