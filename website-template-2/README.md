# Veloria Living Website (XAMPP Ready)

Website resmi Veloria Living dengan UI responsif (desktop/tablet/mobile), animasi reveal, serta backend PHP + MySQL untuk menyimpan form konsultasi.

## Fitur Utama

- Tampilan premium modern
- Responsif untuk desktop, tablet, dan mobile
- Animasi menu mobile dan reveal saat scroll
- Form konsultasi aktif, tersimpan ke MySQL
- Halaman admin untuk melihat leads masuk

## Struktur Folder

```txt
website-template-2/
  index.php
  index.html
  layanan.php
  konsultasi.php
  assets/
    css/style.css
    js/script.js
    images/*.{jpg,png,webp}
  actions/
    submit_contact.php
  config/
    database.php
  admin/
    leads.php
  database/
    schema.sql
```

## Cara Menjalankan di XAMPP

1. Pastikan `Apache` dan `MySQL` di XAMPP sudah `Start`.
2. Pastikan project ada di `D:\xampp\htdocs\website-template-2`.
3. Buat database dan tabel:
   - Buka `http://localhost/phpmyadmin`
   - Import file `database/schema.sql`
4. Cek konfigurasi di `config/database.php`:
   - Host: `127.0.0.1`
   - Port: `3306`
   - DB: `veloria_living`
   - User: `root`
   - Password: kosong
5. Akses website: `http://localhost/website-template-2/`
6. Akses admin leads: `http://localhost/website-template-2/admin/leads.php`

## Catatan Keamanan

Versi ini belum menambahkan login admin/auth, CSRF token, dan captcha. Untuk production, fitur tersebut perlu ditambahkan.
