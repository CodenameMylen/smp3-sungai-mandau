<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendCredentialEmailJob;
use App\Models\Jurusan;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Teacher;
use App\Models\TeacherRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PpdbController extends Controller
{
    public function index(Request $request): View
    {
        $jurusans = Jurusan::query()->orderBy('kode')->get(['id', 'kode', 'nama', 'kuota_ppdb']);
        $selectedJurusanId = (int) $request->integer('jurusan_id', 0);
        $selectedStatus = (string) $request->string('status', '');

        $studentRegistrationsQuery = StudentRegistration::query()
            ->with([
                'jurusan:id,kode,nama',
                'subJurusan:id,jurusan_id,kode,nama',
            ])
            ->whereNotNull('nilai_rata_rata')
            ->when($selectedJurusanId > 0, fn (Builder $query) => $query->where('jurusan_id', $selectedJurusanId))
            ->when(in_array($selectedStatus, ['pending', 'approved', 'rejected', 'revision_requested'], true), fn (Builder $query) => $query->where('status', $selectedStatus))
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at');

        $studentRegistrations = $studentRegistrationsQuery->paginate(15)->withQueryString();

        $rankingInfo = [];
        foreach ($studentRegistrations as $registration) {
            if (! $registration->jurusan_id || $registration->nilai_rata_rata === null) {
                $rankingInfo[$registration->id] = [
                    'rank' => null,
                    'is_within_quota' => false,
                    'cutoff_score' => null,
                ];
                continue;
            }

            $jurusan = $jurusans->firstWhere('id', $registration->jurusan_id);
            $quota = $jurusan ? $jurusan->kuota_ppdb : 100;

            $rank = $this->calculateJurusanRank($registration);
            $rankingInfo[$registration->id] = [
                'rank' => $rank,
                'is_within_quota' => $rank <= $quota,
                'cutoff_score' => $this->cutoffScore((int) $registration->jurusan_id, $quota),
            ];
        }

        $jurusanStatistics = [];
        foreach ($jurusans as $jurusan) {
            $jurusanBase = $this->jurusanRankingBase((int) $jurusan->id);
            $total = (clone $jurusanBase)->count();

            if ($total === 0) {
                continue;
            }

            $quota = $jurusan->kuota_ppdb;
            $jurusanStatistics[] = [
                'jurusan' => $jurusan,
                'total' => $total,
                'top_score' => (clone $jurusanBase)->orderByDesc('nilai_rata_rata')->value('nilai_rata_rata'),
                'cutoff_score' => $this->cutoffScore((int) $jurusan->id, $quota),
                'accepted_count' => min($quota, $total),
            ];
        }

        return view('admin.ppdb.index', [
            'jurusans' => $jurusans,
            'selectedJurusanId' => $selectedJurusanId,
            'selectedStatus' => $selectedStatus,
            'studentRegistrations' => $studentRegistrations,
            'rankingInfo' => $rankingInfo,
            'jurusanStatistics' => $jurusanStatistics,
            'teacherRegistrations' => TeacherRegistration::query()->latest()->paginate(10),
        ]);
    }

    public function updateQuota(Request $request): RedirectResponse
    {
        $request->validate([
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'kuota_ppdb' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $jurusan = Jurusan::findOrFail($request->input('jurusan_id'));
        $jurusan->update([
            'kuota_ppdb' => $request->input('kuota_ppdb'),
        ]);

        return back()->with('success', 'Kuota PPDB untuk jurusan ' . $jurusan->nama . ' berhasil diperbarui menjadi ' . $jurusan->kuota_ppdb . ' siswa.');
    }

    public function approveStudent(Request $request, StudentRegistration $registration): RedirectResponse
    {
        if (! $registration->jurusan_id || $registration->nilai_rata_rata === null) {
            return back()->with('error', 'Pendaftar belum memiliki data jurusan atau nilai yang valid.');
        }

        $jurusan = Jurusan::find($registration->jurusan_id);
        $quota = $jurusan ? $jurusan->kuota_ppdb : 100;

        $rank = $this->calculateJurusanRank($registration);
        if ($rank > $quota) {
            return back()->with('error', 'Pendaftar berada di peringkat '.$rank.' jurusan dan berada di luar kuota '.$quota.' siswa.');
        }

        $this->executeStudentApproval($request->user()->id, $registration);

        return back()->with('success', 'Pendaftar siswa disetujui dan email kredensial dikirim.');
    }

    public function approveAllWithinQuota(Request $request): RedirectResponse
    {
        $selectedJurusanId = (int) $request->input('jurusan_id', 0);
        if ($selectedJurusanId <= 0) {
            return back()->with('error', 'Silakan pilih jurusan spesifik terlebih dahulu untuk melakukan persetujuan massal.');
        }

        $jurusan = Jurusan::findOrFail($selectedJurusanId);
        $quota = $jurusan->kuota_ppdb;

        // Dapatkan pendaftar berstatus pending yang memiliki nilai rata-rata
        $pendingRegistrations = StudentRegistration::query()
            ->where('jurusan_id', $selectedJurusanId)
            ->where('status', 'pending')
            ->whereNotNull('nilai_rata_rata')
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->get();

        $approvedCount = 0;
        foreach ($pendingRegistrations as $registration) {
            $rank = $this->calculateJurusanRank($registration);
            if ($rank <= $quota) {
                $this->executeStudentApproval($request->user()->id, $registration);
                $approvedCount++;
            }
        }

        if ($approvedCount === 0) {
            return back()->with('info', 'Tidak ada pendaftar berstatus pending yang berada di dalam kuota untuk jurusan ini.');
        }

        return back()->with('success', $approvedCount . ' siswa dalam kuota peringkat teratas berhasil disetujui.');
    }

    private function executeStudentApproval(int $executorId, StudentRegistration $registration): void
    {
        $role = Role::query()->where('slug', 'siswa')->firstOrFail();
        $password = Str::password(10);
        $nis = $this->generateStudentId();

        $user = User::query()->updateOrCreate(
            ['email' => $registration->email],
            [
                'role_id' => $role->id,
                'name' => $registration->nama_lengkap,
                'email' => $registration->email,
                'nomor_induk' => $nis,
                'no_hp' => $registration->no_hp_siswa,
                'alamat' => $registration->alamat,
                'password' => $password,
                'is_active' => true,
            ]
        );

        Student::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nis' => $nis,
                'tempat_lahir' => $registration->tempat_lahir,
                'tanggal_lahir' => $registration->tanggal_lahir,
                'no_hp_orang_tua' => $registration->no_hp_orang_tua,
                'jurusan_id' => $registration->jurusan_id,
                'sub_jurusan_id' => $registration->sub_jurusan_id,
                'foto' => $registration->foto,
            ]
        );

        $registration->update([
            'status'                  => 'approved',
            'reviewed_at'             => now(),
            'reviewed_by'             => $executorId,
            'assigned_nisn'           => $nis,
            'assigned_nomor_induk'    => $nis,
            'assigned_password_hint'  => $password,
        ]);

        SendCredentialEmailJob::dispatch(
            'siswa',
            $registration->email,
            $registration->nama_lengkap,
            $nis,
            $password,
            route('login')
        );
    }

    public function approveTeacher(Request $request, TeacherRegistration $registration): RedirectResponse
    {
        $role = Role::query()->where('slug', 'guru')->firstOrFail();
        $password = Str::password(10);
        $nig = $this->generateTeacherId();

        $user = User::query()->updateOrCreate(
            ['email' => $registration->email],
            [
                'role_id' => $role->id,
                'name' => $registration->nama_lengkap,
                'email' => $registration->email,
                'nomor_induk' => $nig,
                'no_hp' => $registration->no_hp,
                'alamat' => $registration->alamat,
                'password' => $password,
                'is_active' => true,
            ]
        );

        Teacher::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nig' => $nig,
                'nip' => $registration->nip,
                'keahlian_jurusan' => $registration->keahlian_jurusan,
            ]
        );

        $registration->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        SendCredentialEmailJob::dispatch(
            'guru',
            $registration->email,
            $registration->nama_lengkap,
            $nig,
            $password,
            route('login')
        );

        return back()->with('success', 'Pendaftar guru disetujui dan email kredensial dikirim.');
    }

    public function rejectStudent(Request $request, StudentRegistration $registration): RedirectResponse
    {
        $registration->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
            'catatan' => $request->input('catatan'),
        ]);

        return back()->with('success', 'Pendaftaran siswa berhasil ditolak.');
    }

    public function requestRevisionStudent(Request $request, StudentRegistration $registration): RedirectResponse
    {
        $request->validate(['catatan' => ['required', 'string', 'max:1000']]);

        $registration->update([
            'status' => 'revision_requested',
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
            'catatan' => $request->input('catatan'),
        ]);

        return back()->with('success', 'Permintaan revisi berhasil dikirim ke pendaftar.');
    }

    public function rejectTeacher(Request $request, TeacherRegistration $registration): RedirectResponse
    {
        $registration->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
            'catatan' => $request->input('catatan'),
        ]);

        return back()->with('success', 'Pendaftaran guru berhasil ditolak.');
    }

    public function requestRevisionTeacher(Request $request, TeacherRegistration $registration): RedirectResponse
    {
        $request->validate(['catatan' => ['required', 'string', 'max:1000']]);

        $registration->update([
            'status' => 'revision_requested',
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
            'catatan' => $request->input('catatan'),
        ]);

        return back()->with('success', 'Permintaan revisi berhasil dikirim ke pendaftar guru.');
    }

    private function generateStudentId(): string
    {
        return 'NIS'.now()->format('ymd').str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
    }

    private function generateTeacherId(): string
    {
        return 'NIG'.now()->format('ymd').str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
    }

    private function jurusanRankingBase(int $jurusanId): Builder
    {
        return StudentRegistration::query()
            ->where('jurusan_id', $jurusanId)
            ->whereNotNull('nilai_rata_rata')
            ->whereIn('status', ['pending', 'approved']);
    }

    private function cutoffScore(int $jurusanId, int $quota): ?float
    {
        $cutoff = $this->jurusanRankingBase($jurusanId)
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->skip($quota - 1)
            ->value('nilai_rata_rata');

        return $cutoff !== null ? (float) $cutoff : null;
    }

    private function calculateJurusanRank(StudentRegistration $registration): int
    {
        $score = (float) $registration->nilai_rata_rata;
        $createdAt = $registration->created_at;

        return $this->jurusanRankingBase((int) $registration->jurusan_id)
            ->where(function (Builder $query) use ($score, $createdAt, $registration) {
                $query->where('nilai_rata_rata', '>', $score)
                    ->orWhere(function (Builder $tieScore) use ($score, $createdAt, $registration) {
                        $tieScore->where('nilai_rata_rata', $score)
                            ->where(function (Builder $tieTime) use ($createdAt, $registration) {
                                $tieTime->where('created_at', '<', $createdAt)
                                    ->orWhere(function (Builder $sameTime) use ($createdAt, $registration) {
                                        $sameTime->where('created_at', $createdAt)
                                            ->where('id', '<=', $registration->id);
                                    });
                            });
                    });
            })
            ->count();
    }
}
