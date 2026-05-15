<a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">Dashboard</a>
<a href="{{ route('siswa.jadwal.index') }}" class="{{ request()->routeIs('siswa.jadwal.*') ? 'active' : '' }}">Jadwal & Mata Pelajaran</a>
<a href="{{ route('siswa.kalender.index') }}" class="{{ request()->routeIs('siswa.kalender.*') ? 'active' : '' }}">Kalender Akademik</a>
<a href="{{ route('siswa.nilai.index') }}" class="{{ request()->routeIs('siswa.nilai.*') ? 'active' : '' }}">Nilai</a>
<a href="{{ route('siswa.tagihan.index') }}" class="{{ request()->routeIs('siswa.tagihan.index') ? 'active' : '' }}">Tagihan Sekolah</a>
<a href="{{ route('siswa.tagihan.riwayat') }}" class="{{ request()->routeIs('siswa.tagihan.riwayat') ? 'active' : '' }}">Riwayat Pembayaran</a>
<a href="{{ route('siswa.laporan.index') }}" class="{{ request()->routeIs('siswa.laporan.*') ? 'active' : '' }}">Laporan Pencapaian</a>
<a href="{{ route('siswa.struktur-siswa.index') }}" class="{{ request()->routeIs('siswa.struktur-siswa.*') ? 'active' : '' }}">Struktur Siswa</a>
<a href="{{ route('siswa.profil.edit') }}" class="{{ request()->routeIs('siswa.profil.*') ? 'active' : '' }}">Profil Saya</a>
