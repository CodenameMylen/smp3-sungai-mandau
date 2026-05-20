<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StudentRegistrationRequest;
use App\Models\Jurusan;
use App\Models\StudentRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentRegistrationController extends Controller
{
    public function create(Request $request)
    {
        $registration = StudentRegistration::where('user_id', auth()->id())->first();
        if ($registration && $registration->status !== 'revision_requested') {
            return redirect()->route('pendaftar.dashboard')->with('error', 'Anda sudah mendaftar dan tidak dapat mengisi form lagi.');
        }

        $jurusans = Jurusan::query()->with('subJurusans')->orderBy('kode')->get();
        $defaultJurusanId = (int) ($jurusans->first()?->id ?? 0);
        $selectedRankingJurusanId = (int) $request->integer('ranking_jurusan_id', $defaultJurusanId);

        if (! $jurusans->pluck('id')->contains($selectedRankingJurusanId)) {
            $selectedRankingJurusanId = $defaultJurusanId;
        }

        $selectedJurusan = $jurusans->firstWhere('id', $selectedRankingJurusanId);
        $kuotaPerJurusan = $selectedJurusan ? $selectedJurusan->kuota_ppdb : 100;

        $rankingQuery = StudentRegistration::query()
            ->where('jurusan_id', $selectedRankingJurusanId)
            ->whereNotNull('nilai_rata_rata')
            ->whereIn('status', ['pending', 'approved']);

        $rankedRegistrations = (clone $rankingQuery)
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->limit($kuotaPerJurusan)
            ->get([
                'id',
                'nama_lengkap',
                'nilai_rata_rata',
                'nilai_bahasa_indonesia',
                'nilai_matematika',
                'nilai_ipa',
                'nilai_bahasa_inggris',
                'created_at',
            ]);

        $totalPendaftarJurusan = (clone $rankingQuery)->count();
        $nilaiBatasLolos = (clone $rankingQuery)
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->skip($kuotaPerJurusan - 1)
            ->value('nilai_rata_rata');

        $registeredStudents = StudentRegistration::query()
            ->with([
                'jurusan:id,kode,nama',
                'subJurusan:id,jurusan_id,kode,nama',
            ])
            ->whereNotNull('nilai_rata_rata')
            ->when($selectedRankingJurusanId > 0, fn ($query) => $query->where('jurusan_id', $selectedRankingJurusanId))
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('public.daftar-siswa', [
            'registration' => $registration,
            'jurusans' => $jurusans,
            'selectedRankingJurusanId' => $selectedRankingJurusanId,
            'rankedRegistrations' => $rankedRegistrations,
            'registeredStudents' => $registeredStudents,
            'totalPendaftarJurusan' => $totalPendaftarJurusan,
            'nilaiBatasLolos' => $nilaiBatasLolos,
            'kuotaPerJurusan' => $kuotaPerJurusan,
        ]);
    }

    public function store(StudentRegistrationRequest $request): RedirectResponse
    {
        $existing = StudentRegistration::where('user_id', auth()->id())->first();
        if ($existing && $existing->status !== 'revision_requested') {
            return redirect()->route('pendaftar.dashboard')->with('error', 'Pendaftaran hanya bisa dilakukan satu kali.');
        }

        $data = $request->validated();

        $nilaiBahasaIndonesia = (float) $data['nilai_bahasa_indonesia'];
        $nilaiMatematika = (float) $data['nilai_matematika'];
        $nilaiIpa = (float) $data['nilai_ipa'];
        $nilaiBahasaInggris = (float) $data['nilai_bahasa_inggris'];

        $data['nilai_rata_rata'] = round((
            $nilaiBahasaIndonesia +
            $nilaiMatematika +
            $nilaiIpa +
            $nilaiBahasaInggris
        ) / 4, 2);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('registrasi/siswa/foto', 'public');
        }
        if ($request->hasFile('file_kk')) {
            $data['file_kk'] = $request->file('file_kk')->store('registrasi/siswa/kk', 'public');
        }
        if ($request->hasFile('file_ijazah_smp')) {
            $data['file_ijazah_smp'] = $request->file('file_ijazah_smp')->store('registrasi/siswa/ijazah', 'public');
        }

        if ($existing && $existing->status === 'revision_requested') {
            $data['status'] = 'pending';
            $existing->update($data);
            $msg = 'Revisi pendaftaran siswa berhasil dikirim. Tunggu verifikasi admin.';
        } else {
            StudentRegistration::create($data);
            $msg = 'Pendaftaran siswa berhasil dikirim. Tunggu verifikasi admin.';
        }

        return redirect()->route('pendaftar.dashboard')->with('success', $msg);
    }
}
