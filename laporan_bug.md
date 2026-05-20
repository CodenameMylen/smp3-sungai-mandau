# Laporan Perbaikan Masalah (Bug Report) & Implementasi Fitur Website SMK
Tanggal: 20 Mei 2026

Berikut adalah daftar masalah (bug) yang ditemukan pada website sekolah, beserta deskripsi dan solusi teknis yang telah diimplementasikan:

---

### Masalah 1: Error Inkompatibilitas Controller (Laravel 11 `authorizeResource` Undefined)
* **Nama Masalah**: *Call to undefined method authorizeResource() on Controller*
* **Deskripsi Masalah**: Ketika mengakses halaman admin (seperti Manajemen Jurusan, Kelas, atau Berita), sistem mengalami *crash* dengan pesan error bahwa fungsi `authorizeResource()` tidak ditemukan. Hal ini dikarenakan Laravel 11 menggunakan base controller yang sangat sederhana dan tidak secara default mewarisi fungsi middleware dan otorisasi resource dari framework sebelumnya.
* **Solusi**: Mengembalikan kompatibilitas legacy controller pada `App\Http\Controllers\Controller` dengan cara:
  - Mengubah base controller agar mengekstensi `Illuminate\Routing\Controller` (yang memiliki fungsi penanganan middleware).
  - Menyematkan trait `Illuminate\Foundation\Auth\Access\AuthorizesRequests` agar method otorisasi resource (`authorizeResource`) dapat digunakan kembali di seluruh sub-controller admin.

---

### Masalah 2: Input Nilai Rapor PPDB Dapat Dikosongkan (Tidak Wajib)
* **Nama Masalah**: *Unvalidated / Nullable Student Registration Grades Input*
* **Deskripsi Masalah**: Form pendaftaran siswa baru (PPDB) mengizinkan pengiriman data meskipun kolom nilai rapor (Bahasa Indonesia, Matematika, IPA, dan Bahasa Inggris) dalam keadaan kosong. Hal ini memicu error pembagian nol saat menghitung rata-rata nilai serta berpotensi merusak data pendaftaran siswa.
* **Solusi**: 
  - Memperbarui request validation pada kelas `StudentRegistrationRequest` agar kolom nilai wajib diisi (`required`), berformat angka (`numeric`), dan berada dalam rentang nilai 0 hingga 100 (`between:0,100`).
  - Menambahkan atribut HTML `required` pada setiap kolom nilai rapor di template form pendaftaran `daftar-siswa.blade.php` agar mendapatkan validasi awal dari browser sebelum dikirim ke server.

---

### Masalah 3: Navigasi Pendaftaran PPDB Tidak Tersedia di Halaman Utama
* **Nama Masalah**: *Missing PPDB Registration Call-to-Action on Homepage*
* **Deskripsi Masalah**: Pengunjung website kesulitan menemukan cara untuk mendaftar karena tidak adanya tombol pendaftaran PPDB di halaman utama (Beranda).
* **Solusi**: 
  - Menambahkan tombol "Daftar PPDB Siswa Baru" yang menonjol dan estetik pada bagian banner/hero section beranda utama.
  - Merapikan struktur tampilan informasi beranda agar alur pendaftaran mudah dipahami oleh calon siswa baru.

---

### Masalah 4: Nilai Batas Kelulusan Sementara Bersifat Statis
* **Nama Masalah**: *Static PPDB Cutoff Score Calculation*
* **Deskripsi Masalah**: Nilai batas kelulusan sementara tidak diperbarui secara otomatis. Akibatnya, calon pendaftar tidak bisa mengetahui standar nilai rata-rata minimum dari persaingan pendaftar lain yang masuk dalam kuota jurusan.
* **Solusi**: Mengimplementasikan fungsi pemeringkatan dinamis (*real-time cutoff score*) pada controller publik:
  - Nilai batas sementara dihitung secara otomatis dengan mencari nilai rata-rata terendah dari kuota pendaftar teratas (menggunakan fungsi `skip(kuota - 1)` pada urutan nilai rata-rata tertinggi).
  - Jika jumlah pendaftar masih kurang dari total kuota, nilai batas sementara akan menampilkan tanda hubung (`-`) untuk menghindari kebingungan data sebelum kuota terpenuhi.

---

### Masalah 5: Inkonsistensi Validasi Tingkat Kelas pada Manajemen Kelas
* **Nama Masalah**: *Class Level Range Validation Inconsistency (1-3 vs 10-12)*
* **Deskripsi Masalah**: Validator pada form edit/tambah kelas membatasi nilai input `tingkat` kelas pada rentang `10` sampai `12` (X, XI, XII). Namun, database seeder mendaftarkan kelas dengan nilai `1`, `2`, dan `3` untuk mewakili tingkat tersebut. Hal ini menyebabkan kegagalan validasi dan error sistem saat admin mengedit kelas yang ada di database.
* **Solusi**:
  - Mengubah aturan validasi `tingkat` di `KelasController` menjadi rentang `min:1` dan `max:3` agar sinkron dengan struktur database.
  - Mengubah form input teks angka tingkat kelas pada file `create.blade.php` dan `edit.blade.php` menjadi select dropdown yang elegan (Tingkat X, XI, dan XII) agar admin tidak salah memasukkan angka.

---

### Masalah 6: Daya Tampung Kuota PPDB Statis per Jurusan
* **Nama Masalah**: *Static PPDB Quota and Unlinked School Class Capacity*
* **Deskripsi Masalah**: Daya tampung kuota PPDB diatur secara manual dan statis di database. Padahal, kuota PPDB sekolah menengah kejuruan (SMK) idealnya dinamis berdasarkan jumlah kelas rombongan belajar (rombel) tingkat X yang tersedia untuk menampung siswa baru tersebut.
* **Solusi**:
  - Mengubah kuota PPDB per jurusan agar dihitung secara otomatis berdasarkan jumlah kelas Tingkat X (tingkat 1) yang aktif pada jurusan tersebut.
  - Setiap penambahan 1 kelas Tingkat X baru akan secara otomatis meningkatkan kuota penerimaan sebesar 48 siswa (kapasitas maksimal 1 kelas = 48 siswa).
  - Integrasi ini membuat nilai batas sementara dan kuota kelulusan massal di halaman admin PPDB langsung ter-update secara otomatis saat admin memanipulasi kelas.
