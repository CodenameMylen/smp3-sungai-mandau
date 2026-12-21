<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ResetController extends Controller
{
    private const ALLOWED_CATEGORIES = [
        'akademik',
        'jadwal_presensi',
        'kelas_siswa',
        'keuangan',
        'ppdb',
        'pencapaian',
    ];

    public function index(): View
    {
        return view('admin.reset-sistem.index');
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'confirmation' => ['required', 'string', 'in:RESET'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['string', Rule::in(self::ALLOWED_CATEGORIES)],
        ], [
            'confirmation.in' => 'Konfirmasi harus ditulis dengan kata "RESET" (huruf besar).',
            'confirmation.required' => 'Masukkan kata konfirmasi untuk melanjutkan.',
            'categories.required' => 'Pilih minimal satu kategori data untuk di-reset.',
            'categories.min' => 'Pilih minimal satu kategori data untuk di-reset.',
        ]);

        $categories = $validated['categories'];

        Log::warning('Admin initiated system data reset.', [
            'user_id' => $request->user()?->id,
            'ip' => $request->ip(),
            'categories' => $categories,
        ]);

        try {
            Schema::disableForeignKeyConstraints();

            // 1. Nilai & Tugas Akademik
            if (in_array('akademik', $categories)) {
                DB::table('final_grades')->truncate();
                DB::table('homeroom_student_grades')->truncate();
                DB::table('task_submissions')->truncate();
                DB::table('tasks')->truncate();
            }

            // 2. Jadwal, Pertemuan & Presensi
            if (in_array('jadwal_presensi', $categories)) {
                DB::table('attendances')->truncate();
                DB::table('attendance_sessions')->truncate();
                DB::table('meetings')->truncate();
                DB::table('schedules')->truncate();
                DB::table('teacher_subject_classes')->truncate();
            }

            // 3. Kelas, Wali Kelas & Organisasi Siswa
            if (in_array('kelas_siswa', $categories)) {
                DB::table('class_officers')->truncate();
                DB::table('class_students')->truncate();
                DB::table('school_classes')->update(['wali_kelas_id' => null]);
            }

            // 4. Tagihan & Keuangan
            if (in_array('keuangan', $categories)) {
                DB::table('bill_payments')->truncate();
                DB::table('bills')->truncate();
            }

            // 5. Pendaftaran PPDB & Registrasi Guru
            if (in_array('ppdb', $categories)) {
                DB::table('student_registrations')->truncate();
                DB::table('teacher_registrations')->truncate();
            }

            // 6. Pencapaian & Prestasi Siswa
            if (in_array('pencapaian', $categories)) {
                DB::table('student_achievements')->truncate();
            }

            Schema::enableForeignKeyConstraints();

            return redirect()->back()->with('success', 'Sistem berhasil di-reset sesuai dengan kategori yang dipilih! Sekarang website siap digunakan kembali seperti baru.');
        } catch (\Exception $e) {
            Schema::enableForeignKeyConstraints();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mereset data: ' . $e->getMessage());
        }
    }
}
