<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StrukturController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $guruLogin = auth()->user()->teacher?->load('user', 'jurusan');
        $jurusanId = $guruLogin?->jurusan_id;
        $jurusanNama = $guruLogin?->jurusan?->nama ?? '-';

        $strukturPimpinanQuery = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->whereNotNull('teachers.jabatan_struktural')
            ->where(function ($query): void {
                $query
                    ->where('teachers.jabatan_struktural', 'like', 'Kepala Sekolah%')
                    ->orWhere('teachers.jabatan_struktural', 'like', 'Wakil Kepala Sekolah%');
            })
            ->where('users.is_active', true);

        $kepalaJurusanQuery = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->where('teachers.is_kepala_jurusan', true)
            ->where('teachers.jurusan_id', $jurusanId)
            ->where('users.is_active', true);

        $teacherIdsKejuruan = collect();
        $teacherIdsNonKejuruan = collect();

        if ($jurusanId) {
            $teacherIdsKejuruan = DB::table('teacher_subject_classes as tsc')
                ->join('school_classes as sc', 'sc.id', '=', 'tsc.school_class_id')
                ->join('subjects as s', 's.id', '=', 'tsc.subject_id')
                ->where('sc.jurusan_id', $jurusanId)
                ->where('s.jurusan_id', $jurusanId)
                ->distinct()
                ->pluck('tsc.teacher_id');

            $teacherIdsNonKejuruan = DB::table('teacher_subject_classes as tsc')
                ->join('school_classes as sc', 'sc.id', '=', 'tsc.school_class_id')
                ->join('subjects as s', 's.id', '=', 'tsc.subject_id')
                ->where('sc.jurusan_id', $jurusanId)
                ->whereNull('s.jurusan_id')
                ->whereNotIn('tsc.teacher_id', $teacherIdsKejuruan->all())
                ->distinct()
                ->pluck('tsc.teacher_id');
        }

        $guruKejuruanQuery = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->where('teachers.is_kepala_jurusan', false)
            ->where('users.is_active', true);

        $guruNonKejuruanQuery = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->where('users.is_active', true);

        if ($teacherIdsKejuruan->isNotEmpty()) {
            $guruKejuruanQuery->whereIn('teachers.id', $teacherIdsKejuruan->all());
        } else {
            $guruKejuruanQuery->whereRaw('1 = 0');
        }

        if ($teacherIdsNonKejuruan->isNotEmpty()) {
            $guruNonKejuruanQuery->whereIn('teachers.id', $teacherIdsNonKejuruan->all());
        } else {
            $guruNonKejuruanQuery->whereRaw('1 = 0');
        }

        if ($q !== '') {
            $strukturPimpinanQuery->where(function ($query) use ($q): void {
                $query
                    ->where('users.name', 'like', '%'.$q.'%')
                    ->orWhere('teachers.jabatan_struktural', 'like', '%'.$q.'%');
            });

            $kepalaJurusanQuery->where(function ($query) use ($q): void {
                $query
                    ->where('users.name', 'like', '%'.$q.'%')
                    ->orWhereHas('jurusan', fn ($jurusanQuery) => $jurusanQuery->where('nama', 'like', '%'.$q.'%'));
            });

            $guruKejuruanQuery->where(function ($query) use ($q): void {
                $query
                    ->where('users.name', 'like', '%'.$q.'%')
                    ->orWhere('teachers.nig', 'like', '%'.$q.'%')
                    ->orWhere('teachers.jabatan_struktural', 'like', '%'.$q.'%')
                    ->orWhereHas('jurusan', fn ($jurusanQuery) => $jurusanQuery->where('nama', 'like', '%'.$q.'%'));
            });

            $guruNonKejuruanQuery->where(function ($query) use ($q): void {
                $query
                    ->where('users.name', 'like', '%'.$q.'%')
                    ->orWhere('teachers.nig', 'like', '%'.$q.'%')
                    ->orWhere('teachers.jabatan_struktural', 'like', '%'.$q.'%')
                    ->orWhereHas('jurusan', fn ($jurusanQuery) => $jurusanQuery->where('nama', 'like', '%'.$q.'%'));
            });
        }

        $strukturPimpinan = $strukturPimpinanQuery
            ->orderBy('teachers.urutan_struktur')
            ->orderBy('users.name')
            ->get();

        $kepalaJurusan = $kepalaJurusanQuery->first();

        $guruKejuruan = $guruKejuruanQuery
            ->orderBy('users.name')
            ->paginate(16)
            ->withQueryString();

        $kepalaSekolah = $strukturPimpinan->first(function ($person) {
            $jabatan = strtolower((string) $person->jabatan_struktural);

            return str_contains($jabatan, 'kepala sekolah') && ! str_contains($jabatan, 'wakil');
        });

        $wakilKepala = $strukturPimpinan
            ->filter(function ($person) {
                $jabatan = strtolower((string) $person->jabatan_struktural);

                return str_contains($jabatan, 'wakil kepala sekolah');
            })
            ->values();

        $guruKejuruanBagan = $guruKejuruan->getCollection()->take(12)->values();

        $guruNonKejuruan = $guruNonKejuruanQuery
            ->orderBy('users.name')
            ->paginate(12, ['teachers.*'], 'non_kejuruan_page')
            ->withQueryString();

        return view('guru.struktur.index', [
            'guruLogin' => $guruLogin,
            'jurusanNama' => $jurusanNama,
            'strukturPimpinan' => $strukturPimpinan,
            'kepalaSekolah' => $kepalaSekolah,
            'wakilKepala' => $wakilKepala,
            'kepalaJurusan' => $kepalaJurusan,
            'guruKejuruanBagan' => $guruKejuruanBagan,
            'guruKejuruan' => $guruKejuruan,
            'guruNonKejuruan' => $guruNonKejuruan,
            'q' => $q,
        ]);
    }
}
