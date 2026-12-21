<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\Extracurricular;
use App\Models\Jurusan;
use App\Models\News;
use App\Models\Scholarship;
use App\Models\SchoolService;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const JABATAN_PRIORITY = [
        'Kepala Sekolah' => 1,
        'Wakil Kepala Sekolah Bidang Kurikulum' => 2,
        'Wakil Kepala Sekolah Bidang Kesiswaan' => 3,
        'Wakil Kepala Sekolah Bidang Sarpras' => 4,
        'Komite Sekolah' => 5,
        'Kepala Laboratorium' => 6,
        'Administrasi Kesiswaan' => 7,
        'Tata Usaha' => 8,
        'Operator Layanan Operasional' => 9,
        'Pembina OSIS & Wali Kelas VIII' => 10,
        'Koordinator Kokurikuler' => 11,
        'Guru UKS & Wali Kelas IX' => 12,
        'Wali Kelas VII' => 13,
        'Keamanan' => 14,
        'Guru Mata Pelajaran' => 15,
    ];

    public function index(): View
    {
        $jurusanPilihan = Jurusan::query()->with('subJurusans')->inRandomOrder()->limit(3)->get();
        $jurusanPilihan->each(function (Jurusan $jurusan): void {
            $jurusan->setAttribute('image_path', $this->resolveJurusanImage($jurusan->nama));
        });
        ['strukturInti' => $strukturInti] = $this->getStrukturData();

        return view('public.home', [
            'berita' => News::query()->where('is_published', true)->latest()->paginate(6),
            'jurusanPilihan' => $jurusanPilihan,
            'teachers' => Teacher::query()->with('user', 'jurusan')->orderBy('urutan_struktur')->paginate(15),
            'strukturInti' => $strukturInti->take(8),
            'beasiswas' => Scholarship::query()->where('is_active', true)->latest()->get(),
            'layanans' => SchoolService::query()->where('is_active', true)->get(),
            'ekskuls' => Extracurricular::query()->with('achievements')->where('is_active', true)->get(),
            'kontak' => ContactSetting::query()->first(),
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function galeri(): View
    {
        $galeriDir = public_path('assets/galeri');
        $images = [];

        if (is_dir($galeriDir)) {
            $files = glob($galeriDir.'/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
            natsort($files);
            foreach ($files as $file) {
                $images[] = 'assets/galeri/'.basename($file);
            }
        }

        return view('public.galeri', [
            'images' => $images,
        ]);
    }

    public function berita(): View
    {
        return view('public.berita', [
            'berita' => News::query()->where('is_published', true)->latest()->paginate(9),
        ]);
    }

    public function beritaShow(News $news): View
    {
        abort_unless($news->is_published, 404);

        $otherNews = News::query()
            ->where('is_published', true)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(5)
            ->get();

        return view('public.berita-show', [
            'news' => $news,
            'otherNews' => $otherNews,
        ]);
    }

    public function programKeahlian(): View
    {
        $selectedBidang = (string) request()->query('bidang', 'all');

        $jurusanQuery = Jurusan::query()->with('subJurusans')->orderBy('kode');

        if ($selectedBidang !== 'all') {
            $jurusanQuery->where('slug', $selectedBidang);
        }

        $jurusans = $jurusanQuery->paginate(12)->withQueryString();
        $jurusans->getCollection()->each(function (Jurusan $jurusan): void {
            $jurusan->setAttribute('image_path', $this->resolveJurusanImage($jurusan->nama));
        });

        return view('public.program-keahlian', [
            'jurusans' => $jurusans,
            'selectedBidang' => $selectedBidang,
            'daftarBidang' => Jurusan::query()->orderBy('kode')->get(['nama', 'slug']),
        ]);
    }

    public function programKeahlianShow(Jurusan $jurusan): View
    {
        $jurusan->load(['subJurusans', 'detail']);
        $jurusan->setAttribute('image_path', $this->resolveJurusanImage($jurusan->nama));

        $teachers = Teacher::query()
            ->where('jurusan_id', $jurusan->id)
            ->with('user')
            ->orderByDesc('id')
            ->get();

        return view('public.program-keahlian-show', [
            'jurusan' => $jurusan,
            'teachers' => $teachers,
            'detail' => $jurusan->detail,
        ]);
    }

    public function pendidik(): View
    {
        ['strukturInti' => $strukturInti, 'kepalaJurusans' => $kepalaJurusans] = $this->getStrukturData();

        return view('public.pendidik', [
            'teachers' => Teacher::query()->with('user', 'jurusan')->orderBy('urutan_struktur')->paginate(20),
            'jurusans' => Jurusan::query()->orderBy('kode')->get(),
            'strukturInti' => $strukturInti,
            'kepalaJurusans' => $kepalaJurusans,
        ]);
    }

    public function layanan(): View
    {
        return view('public.layanan', [
            'layanans' => SchoolService::query()->where('is_active', true)->paginate(12),
            'ekskuls' => Extracurricular::query()->with('achievements')->where('is_active', true)->latest()->take(8)->get(),
        ]);
    }

    public function ekstrakurikuler(): View
    {
        return view('public.ekstrakurikuler', [
            'ekskuls' => Extracurricular::query()->with('achievements')->where('is_active', true)->paginate(12),
        ]);
    }

    public function ppdbRanking(): View
    {
        $jurusans = \App\Models\Jurusan::query()->orderBy('kode')->get(['id', 'kode', 'nama', 'kuota_ppdb']);
        $selectedJurusanId = (int) request()->integer('jurusan_id', 0);

        $rankingQuery = \App\Models\StudentRegistration::query()
            ->with(['jurusan:id,kode,nama', 'subJurusan:id,jurusan_id,kode,nama'])
            ->whereNotNull('nilai_rata_rata')
            ->whereIn('status', ['pending', 'approved'])
            ->when($selectedJurusanId > 0, fn ($q) => $q->where('jurusan_id', $selectedJurusanId))
            ->orderByDesc('nilai_rata_rata')
            ->orderBy('created_at');

        $registrations = $rankingQuery->paginate(20)->withQueryString();

        // Hitung kuota jurusan terpilih
        $selectedJurusan = $jurusans->firstWhere('id', $selectedJurusanId);
        $quota = $selectedJurusan ? $selectedJurusan->kuota_ppdb : 0;

        return view('public.ppdb-ranking', [
            'jurusans'          => $jurusans,
            'selectedJurusanId' => $selectedJurusanId,
            'selectedJurusan'   => $selectedJurusan,
            'registrations'     => $registrations,
            'quota'             => $quota,
        ]);
    }

    private function resolveJurusanImage(string $namaJurusan): string
    {
        $nama = Str::lower($namaJurusan);

        return match (true) {
            Str::contains($nama, 'konstruksi') => asset('assets/jurusan/konstruksi.jpg'),
            Str::contains($nama, 'desain permodelan'), Str::contains($nama, 'informasi bangunan') => asset('assets/jurusan/desain-bangunan.jpg'),
            Str::contains($nama, 'teknik mesin') => asset('assets/jurusan/mesin.jpg'),
            Str::contains($nama, 'otomotif') => asset('assets/jurusan/otomotif.jpg'),
            Str::contains($nama, 'pengelasan') => asset('assets/jurusan/pengelasan.jpg'),
            Str::contains($nama, 'elektronika') => asset('assets/jurusan/elektronika.jpg'),
            Str::contains($nama, 'kimia analisis') => asset('assets/jurusan/kimia-analisis.jpg'),
            Str::contains($nama, 'kimia industri') => asset('assets/jurusan/kimia-industri.jpg'),
            Str::contains($nama, 'ketenagalistrikan') => asset('assets/jurusan/ketenagalistrikan.jpg'),
            Str::contains($nama, 'geospasial') => asset('assets/jurusan/geospasial.jpg'),
            Str::contains($nama, 'pengembangan perangkat lunak'), Str::contains($nama, 'gim') => asset('assets/jurusan/pplg.jpg'),
            Str::contains($nama, 'jaringan komputer'), Str::contains($nama, 'telekomunikasi') => asset('assets/jurusan/tjkt.jpg'),
            default => asset('assets/home/majors-students.jpg'),
        };
    }

    private function getStrukturData(): array
    {
        $jabatanRankSql = $this->jabatanRankSql('teachers.jabatan_struktural');

        $teachersWithPosition = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->whereNotNull('teachers.jabatan_struktural')
            ->where('users.is_active', true)
            ->orderByRaw($jabatanRankSql)
            ->orderBy('teachers.urutan_struktur')
            ->orderBy('users.name')
            ->get();

        $strukturInti = $teachersWithPosition
            ->reject(fn (Teacher $teacher): bool => $teacher->is_kepala_jurusan)
            ->values();

        $kepalaJurusans = Teacher::query()
            ->select('teachers.*')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->with('user', 'jurusan')
            ->where('teachers.is_kepala_jurusan', true)
            ->where('users.is_active', true)
            ->orderBy('teachers.jurusan_id')
            ->orderBy('users.name')
            ->get()
            ->values();

        return [
            'strukturInti' => $strukturInti,
            'kepalaJurusans' => $kepalaJurusans,
        ];
    }

    private function jabatanRankSql(string $column): string
    {
        $headOfDepartmentRank = self::JABATAN_PRIORITY['Kepala Jurusan'] ?? 99;
        $fallbackRank = 99;
        $parts = ["CASE"];

        foreach (self::JABATAN_PRIORITY as $jabatan => $rank) {
            if ($jabatan === 'Kepala Jurusan') {
                continue;
            }

            $escapedJabatan = str_replace("'", "''", $jabatan);
            $parts[] = "WHEN {$column} = '{$escapedJabatan}' THEN {$rank}";
        }

        $parts[] = "WHEN {$column} LIKE 'Kepala Jurusan%' THEN {$headOfDepartmentRank}";
        $parts[] = "ELSE {$fallbackRank}";
        $parts[] = "END";

        return implode(' ', $parts);
    }
}
