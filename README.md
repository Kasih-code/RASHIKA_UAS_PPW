<<<<<<< HEAD
# UAS_PPW_RASHIKA
=======
# Paket E — Pengajuan Layanan Surat Akademik

Aplikasi Laravel sederhana untuk mengajukan jenis surat akademik, meninjau
permintaan oleh admin, dan membatasi daftar serta aksi berdasarkan peran dan
pemilik permintaan.

## Menjalankan secara lokal

1. Pastikan PHP, Composer, dan ekstensi PDO SQLite tersedia, lalu jalankan
   `composer install`.
2. Jika `.env` belum ada, salin `.env.example` menjadi `.env`. Buat
   application key hanya untuk konfigurasi baru:

   ```sh
   php artisan key:generate
   ```

3. Atur `DB_CONNECTION=sqlite` dan `DB_DATABASE` di `.env` agar menunjuk ke
   file database ujian yang terisolasi. Jangan arahkan ke database yang berisi
   data penting. Jika `DB_DATABASE` tidak diatur, aplikasi menggunakan
   `database/uas_paket_e.sqlite`. Lalu jalankan:

   ```sh
   php artisan migrate --seed
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Untuk database ujian yang benar-benar baru,
   dapat gunakan `php artisan migrate:fresh --seed`; perintah ini menghapus
   tabel dan data pada database yang dikonfigurasi.

## Akun demo lokal

Semua akun demo menggunakan kata sandi `password`:

| Nama akun | Peran |
| --- | --- |
| `admin` | Admin akademik |
| `pemohon_1` | Pemohon |
| `pemohon_2` | Pemohon |

Nama akun dipetakan ke alamat email berakhiran `@uas.test`. Jangan gunakan
kata sandi demo ini di lingkungan publik.

Seeder menyediakan jenis surat JS01 — Surat Aktif Kuliah dan JS02 — Surat
Pengantar Penelitian, serta dua permintaan awal SR01 dan SR02.

## Pemetaan MVC

- `routes/web.php`: route login/logout, daftar/detail, pengajuan, pembatalan,
  dan keputusan.
- `app/Http/Controllers`: validasi serta alur autentikasi dan permintaan.
- `app/Models`: relasi User–Permintaan–JenisSurat dan pembentukan kode baru.
- `resources/views`: form ber-CSRF dan tampilan HTML dengan escaping Blade.
- `database/migrations` dan `database/seeders`: skema serta data Paket E.
- `tests/Feature/PermintaanFlowTest.php`: uji alur, hak akses, validasi, dan
  keamanan output.

Jalankan pengujian dengan `php artisan test`.

## Debugging

Route detail `/permintaan/{permintaan}` dapat menangkap URL statis
`/permintaan/create` jika didaftarkan lebih dahulu. Route create ditempatkan
sebelum route detail di `routes/web.php`. Uji
`test_applicant_can_open_the_request_form` dan `php artisan route:list` memastikan URL formulir tetap
diarahkan ke controller yang benar.
>>>>>>> 5696d04 (Implement Paket E request workflow)
