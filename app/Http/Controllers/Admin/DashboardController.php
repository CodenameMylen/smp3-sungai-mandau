<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Jurusan;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalSiswa' => Student::query()->count(),
            'totalGuru' => Teacher::query()->count(),
            'totalJurusan' => Jurusan::query()->count(),
            'siswaPerJurusan' => Jurusan::query()
                ->withCount('subJurusans')
                ->get(['id', 'nama'])
                ->map(fn ($item) => ['label' => $item->nama, 'value' => $item->sub_jurusans_count]),
            'tagihanStats' => [
                'lunas' => Bill::query()->where('status', 'lunas')->count(),
                'belum_lunas' => Bill::query()->where('status', '!=', 'lunas')->count(),
            ],
        ]);
    }
}
