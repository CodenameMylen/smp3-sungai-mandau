<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EkstrakurikulerController as AdminEkstrakurikulerController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\HariLiburController as AdminHariLiburController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\PencapaianController as AdminPencapaianController;
use App\Http\Controllers\Admin\PpdbController as AdminPpdbController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\ResetController as AdminResetController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\StudentRegistrationController;
use App\Http\Controllers\Public\TeacherRegistrationController;
use App\Http\Controllers\Webhook\PaymentWebhookController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\KalenderController as GuruKalenderController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Guru\ProfilController as GuruProfilController;
use App\Http\Controllers\Guru\SiswaController as GuruSiswaController;
use App\Http\Controllers\Guru\StrukturKelasController as GuruStrukturKelasController;
use App\Http\Controllers\Guru\StrukturController as GuruStrukturController;
use App\Http\Controllers\Guru\WaliKelasNilaiController as GuruWaliKelasNilaiController;
use App\Http\Controllers\Siswa\AbsensiController as SiswaAbsensiController;
use App\Http\Controllers\Siswa\KalenderController as SiswaKalenderController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\JadwalController as SiswaJadwalController;
use App\Http\Controllers\Siswa\LaporanController as SiswaLaporanController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\ProfilController as SiswaProfilController;
use App\Http\Controllers\Siswa\StrukturSiswaController as SiswaStrukturSiswaController;
use App\Http\Controllers\Siswa\TagihanController as SiswaTagihanController;
use App\Http\Controllers\Siswa\TugasController as SiswaTugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri.index');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita.index');
Route::get('/berita/{news:slug}', [HomeController::class, 'beritaShow'])->name('berita.show');
Route::get('/program-keahlian', [HomeController::class, 'programKeahlian'])->name('program-keahlian.index');
Route::get('/program-keahlian/{jurusan:slug}', [HomeController::class, 'programKeahlianShow'])->name('program-keahlian.show');
Route::get('/pendidik', [HomeController::class, 'pendidik'])->name('pendidik.index');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan.index');
Route::get('/ekstrakurikuler', [HomeController::class, 'ekstrakurikuler'])->name('ekstrakurikuler.index');
Route::get('/ppdb-ranking', [HomeController::class, 'ppdbRanking'])->name('ppdb.ranking');

Route::post('/webhook/payment/{provider}', [PaymentWebhookController::class, 'handle'])
    ->middleware('throttle:webhook')
    ->name('webhook.payment.handle');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role?->slug;

        if (!$role) {
            $role = 'pendaftar';
        }

        return match ($role) {
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'administrasi' => redirect()->route('admin.dashboard'),
            'pendaftar' => redirect()->route('pendaftar.dashboard'),
            default => abort(403, 'Role tidak valid atau Anda tidak memiliki akses.'),
        };
    })->name('dashboard');
});

Route::prefix('pendaftar')->name('pendaftar.')->middleware(['auth', 'role:pendaftar'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pendaftar\DashboardController::class, 'index'])->name('dashboard');
    
    // Form Pendaftaran (hanya untuk role pendaftar)
    Route::get('/daftar-guru', [TeacherRegistrationController::class, 'create'])->name('daftar-guru.create');
    Route::post('/daftar-guru', [TeacherRegistrationController::class, 'store'])->name('daftar-guru.store');
    
    Route::get('/daftar-siswa', [StudentRegistrationController::class, 'create'])->name('daftar-siswa.create');
    Route::post('/daftar-siswa', [StudentRegistrationController::class, 'store'])->name('daftar-siswa.store');
});

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa', 'throttle:sensitive'])->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [SiswaJadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{teacherSubjectClass}', [SiswaJadwalController::class, 'show'])->name('jadwal.show');
    Route::get('/kalender', [SiswaKalenderController::class, 'index'])->name('kalender.index');
    Route::get('/nilai', [SiswaNilaiController::class, 'index'])->name('nilai.index');
    Route::post('/absensi/{attendanceSession}', [SiswaAbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/tagihan', [SiswaTagihanController::class, 'index'])->name('tagihan.index');
    Route::post('/tagihan/{bill}/buat-va', [SiswaTagihanController::class, 'generateVirtualAccount'])->name('tagihan.va.generate');
    Route::post('/tagihan/{bill}/bayar-va', [SiswaTagihanController::class, 'payViaVirtualAccount'])->name('tagihan.va.pay');
    Route::get('/riwayat-tagihan', [SiswaTagihanController::class, 'riwayat'])->name('tagihan.riwayat');
    Route::get('/laporan-pencapaian', [SiswaLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/struktur-siswa', [SiswaStrukturSiswaController::class, 'index'])->name('struktur-siswa.index');
    Route::post('/tugas/{task}', [SiswaTugasController::class, 'submit'])->name('tugas.submit');
    Route::get('/profil', [SiswaProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [SiswaProfilController::class, 'update'])->name('profil.update');
});

Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru', 'throttle:sensitive'])->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [GuruJadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{teacherSubjectClass}', [GuruJadwalController::class, 'show'])->name('jadwal.show');
    Route::get('/kalender', [GuruKalenderController::class, 'index'])->name('kalender.index');
    Route::post('/jadwal/{teacherSubjectClass}/tugas', [GuruJadwalController::class, 'storeTask'])->name('jadwal.tugas.store');
    Route::post('/jadwal/{teacherSubjectClass}/nilai-akhir', [GuruJadwalController::class, 'storeFinalGrade'])->name('jadwal.nilai-akhir.store');
    Route::post('/absensi/buka', [GuruAbsensiController::class, 'openSession'])->name('absensi.open');
    Route::patch('/absensi/{attendanceSession}', [GuruAbsensiController::class, 'updateSession'])->name('absensi.update');
    Route::delete('/absensi/{attendanceSession}', [GuruAbsensiController::class, 'destroySession'])->name('absensi.destroy');
    Route::post('/absensi/manual', [GuruAbsensiController::class, 'manualStore'])->name('absensi.manual.store');
    Route::get('/siswa', [GuruSiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/{student}', [GuruSiswaController::class, 'show'])->name('siswa.show');
    Route::get('/struktur-kelas', [GuruStrukturKelasController::class, 'index'])->name('struktur-kelas.index');
    Route::post('/struktur-kelas/tunjuk', [GuruStrukturKelasController::class, 'assign'])->name('struktur-kelas.assign');
    Route::patch('/struktur-kelas/{classOfficer}/berhentikan', [GuruStrukturKelasController::class, 'dismiss'])->name('struktur-kelas.dismiss');
    Route::get('/struktur-guru', [GuruStrukturController::class, 'index'])->name('struktur.index');
    Route::get('/wali-kelas/nilai', [GuruWaliKelasNilaiController::class, 'index'])->name('wali-kelas.nilai.index');
    Route::get('/wali-kelas/nilai/siswa/{student}', [GuruWaliKelasNilaiController::class, 'showStudent'])->name('wali-kelas.nilai.show');
    Route::post('/wali-kelas/nilai', [GuruWaliKelasNilaiController::class, 'store'])->name('wali-kelas.nilai.store');
    Route::get('/profil', [GuruProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil', [GuruProfilController::class, 'update'])->name('profil.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:administrasi', 'admin.2fa', 'throttle:sensitive'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/manajemen-siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
    Route::get('/manajemen-siswa/{student}', [AdminSiswaController::class, 'show'])->name('siswa.show');
    Route::post('/manajemen-siswa/{student}/tagihan', [AdminSiswaController::class, 'storeBill'])->name('siswa.tagihan.store');

    Route::get('/manajemen-guru', [AdminGuruController::class, 'index'])->name('guru.index');
    Route::post('/manajemen-guru/{teacher}/assign', [AdminGuruController::class, 'assign'])->name('guru.assign');
    Route::patch('/manajemen-guru/{teacher}/struktur', [AdminGuruController::class, 'updateStruktur'])->name('guru.struktur.update');
    Route::patch('/manajemen-guru/{teacher}/wali-kelas', [AdminGuruController::class, 'updateWaliKelas'])->name('guru.wali-kelas.update');

    Route::resource('/jurusan', AdminJurusanController::class);
    Route::resource('/kelas', AdminKelasController::class);

    Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [AdminJadwalController::class, 'store'])->name('jadwal.store');

    Route::resource('/berita', AdminBeritaController::class);
    Route::get('/pencapaian', [AdminPencapaianController::class, 'index'])->name('pencapaian.index');
    Route::post('/pencapaian', [AdminPencapaianController::class, 'store'])->name('pencapaian.store');

    Route::resource('/ekstrakurikuler', AdminEkstrakurikulerController::class);
    Route::get('/hari-libur', [AdminHariLiburController::class, 'index'])->name('hari-libur.index');
    Route::post('/hari-libur', [AdminHariLiburController::class, 'store'])->name('hari-libur.store');
    Route::patch('/hari-libur/{schoolHoliday}', [AdminHariLiburController::class, 'update'])->name('hari-libur.update');
    Route::delete('/hari-libur/{schoolHoliday}', [AdminHariLiburController::class, 'destroy'])->name('hari-libur.destroy');

    Route::get('/ppdb', [AdminPpdbController::class, 'index'])->name('ppdb.index');
    Route::post('/ppdb/quota', [AdminPpdbController::class, 'updateQuota'])->name('ppdb.quota.update');
    Route::post('/ppdb/siswa/approve-all-quota', [AdminPpdbController::class, 'approveAllWithinQuota'])->name('ppdb.siswa.approve-all-quota');
    Route::post('/ppdb/siswa/{registration}/approve', [AdminPpdbController::class, 'approveStudent'])->name('ppdb.siswa.approve');
    Route::post('/ppdb/guru/{registration}/approve', [AdminPpdbController::class, 'approveTeacher'])->name('ppdb.guru.approve');
    Route::post('/ppdb/siswa/{registration}/reject', [AdminPpdbController::class, 'rejectStudent'])->name('ppdb.siswa.reject');
    Route::post('/ppdb/guru/{registration}/reject', [AdminPpdbController::class, 'rejectTeacher'])->name('ppdb.guru.reject');
    Route::post('/ppdb/siswa/{registration}/revision', [AdminPpdbController::class, 'requestRevisionStudent'])->name('ppdb.siswa.revision');
    Route::post('/ppdb/guru/{registration}/revision', [AdminPpdbController::class, 'requestRevisionTeacher'])->name('ppdb.guru.revision');

    Route::get('/profil-sekolah', [ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('/profil-sekolah', [ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');

    Route::get('/reset-sistem', [AdminResetController::class, 'index'])->name('reset-sistem.index');
    Route::post('/reset-sistem', [AdminResetController::class, 'reset'])->name('reset-sistem.reset');
});

require __DIR__.'/auth.php';
