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
    private const PPDB_QUOTA_PER_JURUSAN = 100;

    public function create(Request $request): View
    {
        $jurusans = Jurusan::query()->with('subJurusans')->orderBy('kode')->get();
        $defaultJurusanId = (int) ($jurusans->first()?->id ?? 0);
        $selectedRankingJurusanId = (int) $request->integer('ranking_jurusan_id', $defaultJurusanId);

        if (! $jurusans->pluck('id')->contains($selectedRankingJurusanId)) {
            $selectedRankingJurusanId = $defaultJurusanId;
        }

        $rankingQuery = StudentRegistration::query()
            ->where('jurusan_id', $selectedRankingJurusanId)
            ->whereNotNull('nilai_rata_rata')
            ->whereIn('status', ['pending', 'approved']);

        $rankedRegistrations = (clone $rankingQuery)
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at')
            ->limit(self::PPDB_QUOTA_PER_JURUSAN)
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
            ->skip(self::PPDB_QUOTA_PER_JURUSAN - 1)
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
            'jurusans' => $jurusans,
            'selectedRankingJurusanId' => $selectedRankingJurusanId,
            'rankedRegistrations' => $rankedRegistrations,
            'registeredStudents' => $registeredStudents,
            'totalPendaftarJurusan' => $totalPendaftarJurusan,
            'nilaiBatasLolos' => $nilaiBatasLolos,
            'kuotaPerJurusan' => self::PPDB_QUOTA_PER_JURUSAN,
        ]);
    }

    public function store(StudentRegistrationRequest $request): RedirectResponse
    {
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

        $data['foto'] = $request->file('foto')->store('registrasi/siswa/foto', 'public');
        $data['file_kk'] = $request->file('file_kk')->store('registrasi/siswa/kk', 'public');
        $data['file_ijazah_smp'] = $request->file('file_ijazah_smp')->store('registrasi/siswa/ijazah', 'public');

        StudentRegistration::query()->create($data);

        return redirect()->route('daftar-siswa.create')->with('success', 'Pendaftaran siswa berhasil dikirim. Tunggu verifikasi admin.');
    }
}
