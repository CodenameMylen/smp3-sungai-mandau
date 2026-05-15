<a href="{{ route('guru.dashboard') }}" class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">Dashboard</a>
<a href="{{ route('guru.jadwal.index') }}" class="{{ request()->routeIs('guru.jadwal.*') || request()->routeIs('guru.absensi.*') ? 'active' : '' }}">Jadwal & Absensi</a>
<a href="{{ route('guru.kalender.index') }}" class="{{ request()->routeIs('guru.kalender.*') ? 'active' : '' }}">Kalender Akademik</a>
<a href="{{ route('guru.wali-kelas.nilai.index') }}" class="{{ request()->routeIs('guru.wali-kelas.nilai.*') ? 'active' : '' }}">Nilai Wali Kelas</a>
<a href="{{ route('guru.siswa.index') }}" class="{{ request()->routeIs('guru.siswa.*') ? 'active' : '' }}">Daftar Siswa</a>
<a href="{{ route('guru.struktur-kelas.index') }}" class="{{ request()->routeIs('guru.struktur-kelas.*') ? 'active' : '' }}">Struktur Kelas</a>
<a href="{{ route('guru.struktur.index') }}" class="{{ request()->routeIs('guru.struktur.*') ? 'active' : '' }}">Struktur Guru</a>
<a href="{{ route('guru.profil.edit') }}" class="{{ request()->routeIs('guru.profil.*') ? 'active' : '' }}">Profil Saya</a>
