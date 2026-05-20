<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuruController extends Controller
{
    private const JABATAN_OPTIONS = [
        'Kepala Sekolah',
        'Wakil Kepala Sekolah Bidang Kurikulum',
        'Wakil Kepala Sekolah Bidang Kesiswaan',
        'Wakil Kepala Sekolah Bidang Humas',
        'Wakil Kepala Sekolah Bidang Sarana Prasarana',
        'Kepala Tata Usaha',
        'Kepala Perpustakaan',
        'Koordinator BK',
        'Guru Mata Pelajaran',
    ];

    public function index(Request $request): View
    {
        $jurusans = \App\Models\Jurusan::where('is_active', true)->orderBy('nama')->get();
        $selectedJurusan = null;
        $items = null;

        if ($request->filled('jurusan_id')) {
            $selectedJurusan = \App\Models\Jurusan::find($request->integer('jurusan_id'));
            if ($selectedJurusan) {
                $items = Teacher::query()
                    ->with('user', 'jurusan', 'waliKelasClasses')
                    ->where('jurusan_id', $selectedJurusan->id)
                    ->paginate(15)
                    ->withQueryString();
            }
        }

        $classes = \App\Models\SchoolClass::orderBy('nama')->get();

        return view('admin.guru.index', [
            'jurusans' => $jurusans,
            'selectedJurusan' => $selectedJurusan,
            'items' => $items,
            'jabatanOptions' => self::JABATAN_OPTIONS,
            'classes' => $classes,
        ]);
    }

    public function assign(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'semester' => ['required', 'string', 'max:10'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
        ]);

        TeacherSubjectClass::query()->updateOrCreate(
            [
                'subject_id' => $request->subject_id,
                'school_class_id' => $request->school_class_id,
                'semester' => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
            ],
            [
                'teacher_id' => $teacher->id,
            ]
        );

        return back()->with('success', 'Guru berhasil di-assign ke mata pelajaran dan kelas.');
    }

    public function updateStruktur(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'jabatan_struktural' => ['nullable', 'string', 'max:100'],
            'urutan_struktur' => ['nullable', 'integer', 'min:1', 'max:999'],
            'is_kepala_jurusan' => ['nullable', 'boolean'],
        ]);

        $teacher->load('jurusan');

        $isKepalaJurusan = $request->boolean('is_kepala_jurusan');
        if ($isKepalaJurusan && ! $teacher->jurusan_id) {
            return back()->with('error', 'Guru tanpa jurusan tidak bisa ditetapkan sebagai kepala jurusan.');
        }

        if ($isKepalaJurusan) {
            Teacher::query()
                ->where('jurusan_id', $teacher->jurusan_id)
                ->where('id', '!=', $teacher->id)
                ->update(['is_kepala_jurusan' => false]);
        }

        $jabatan = trim((string) $request->input('jabatan_struktural', ''));
        if ($isKepalaJurusan && $jabatan === '') {
            $jabatan = 'Kepala Jurusan '.($teacher->jurusan?->nama ?? '');
        }

        $teacher->update([
            'jabatan_struktural' => $jabatan !== '' ? $jabatan : null,
            'urutan_struktur' => $request->filled('urutan_struktur') ? (int) $request->urutan_struktur : 999,
            'is_kepala_jurusan' => $isKepalaJurusan,
        ]);

        return back()->with('success', 'Struktur jabatan guru berhasil diperbarui.');
    }

    public function updateWaliKelas(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
        ]);

        $classId = $request->input('school_class_id');

        if ($classId) {
            $class = \App\Models\SchoolClass::findOrFail($classId);
            if ($class->jurusan_id !== $teacher->jurusan_id) {
                return back()->with('error', 'Guru hanya bisa ditugaskan menjadi wali kelas di kelas jurusannya sendiri.');
            }
        }

        // Pertama, hapus guru ini dari kelas manapun yang saat ini dia pimpin sebagai wali kelas
        \App\Models\SchoolClass::query()
            ->where('wali_kelas_id', $teacher->id)
            ->update(['wali_kelas_id' => null]);

        // Kedua, jika ada kelas baru yang dipilih, set wali_kelas_id ke guru ini
        if ($classId) {
            \App\Models\SchoolClass::query()
                ->where('id', $classId)
                ->update(['wali_kelas_id' => $teacher->id]);
        }

        return back()->with('success', 'Wali kelas berhasil diperbarui.');
    }
}
