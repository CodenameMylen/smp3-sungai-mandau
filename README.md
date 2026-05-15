# SMK Adiwiyata - Laravel 11

Sistem website sekolah formal modern berbasis Laravel 11 + Vite + MySQL (XAMPP).

## Stack
- Laravel 11
- Breeze (Blade Auth)
- Sanctum API Token
- Tailwind CSS + Alpine.js
- Chart.js
- SweetAlert2
- Queue + Mail SMTP

## Setup Cepat
1. Salin `.env.example` ke `.env` lalu atur:

```env
APP_NAME="SMK Adiwiyata"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smk_adiwiyata
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@smkadiwiyata.sch.id"
MAIL_FROM_NAME="SMK Adiwiyata"

QUEUE_CONNECTION=database
```

2. Jalankan instalasi:

```bash
composer install
npm install
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run dev
php artisan queue:work
php artisan serve
```

## Akun Uji Coba Per Role
Gunakan akun berikut setelah `migrate:fresh --seed`.

1. Administrasi
- ID Login (Nomor Induk): `ADM0001`
- Password: `Admin@123`

2. Guru
- ID Login (Nomor Induk): `NIG0001`
- Password: `GuruUji#0001!`

3. Siswa
- ID Login (Nomor Induk): `NIS0001`
- Password: `Siswa@123`

## Akun Dummy Sekolah (Massal)
Setelah seeding, sistem otomatis membuat data akun massal:

- Guru: `10 akun per jurusan` (total 120 akun guru)
- Kelas: `6 kelas per jurusan` (X A, X B, XI A, XI B, XII A, XII B)
- Siswa: `48 siswa per kelas` (total 3.456 siswa dummy)

File daftar akun:
- `akunguru.md` -> daftar lengkap akun guru (email + password)
- `akunsiswa.csv` -> daftar lengkap akun siswa (jurusan, kelas, NIS, email, password)
- `akunsiswa.md` -> ringkasan struktur akun siswa

Catatan password akun guru massal:
- Setiap akun guru memiliki password berbeda
- Pola: `Guru#{kode_jurusan_2digit}{urutan_2digit}!`
- Contoh: `guru.02.07@smkadiwiyata.sch.id` -> `Guru#0207!`

## Endpoint API `/api/v1`
Semua endpoint API dilindungi `auth:sanctum`.

- `GET /api/v1/siswa/{id}/jadwal`
- `GET /api/v1/siswa/{id}/nilai`
- `GET /api/v1/siswa/{id}/tagihan`
- `GET /api/v1/guru/{id}/jadwal`
- `GET /api/v1/kelas/{id}/siswa`
- `POST /api/v1/tugas/{id}/submit`
- `GET /api/v1/berita`
- `GET /api/v1/jurusan`
- `GET /api/v1/ekskul`

## Catatan Queue Email
Saat admin approve PPDB siswa/guru, sistem akan:
- Generate NIS/NIG + password
- Membuat akun user role terkait
- Mengirim kredensial via email melalui queue `SendCredentialEmailJob`

Pastikan worker queue aktif:

```bash
php artisan queue:work
```
