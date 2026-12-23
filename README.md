# TuliKarir (versi PHP 8.0 / Laravel 9)

## Menjalankan di VS Code
1. Ekstrak zip, lalu di VS Code: File > Open Folder > pilih folder `tunaker-php80`.
2. Buka Terminal (Ctrl + `) lalu jalankan: `php artisan serve`
   Jika `php` tidak dikenali: `C:\xampp\php\php.exe artisan serve` (atau klik dua kali `JALANKAN.bat`).
3. Buka http://127.0.0.1:8000

Tidak perlu `composer install` atau `npm install`.

## Akun contoh
- Pelamar: aldi / aldi1234
- Admin: admin / admin123

## Database
Bawaan memakai SQLite (`database/database.sqlite`), MySQL tidak perlu dinyalakan.
Jika muncul "could not find driver", aktifkan `extension=pdo_sqlite` di php.ini.

Ingin MySQL (XAMPP): buat database `tunaker_db`, ubah di `.env`:
    DB_CONNECTION=mysql
    DB_DATABASE=tunaker_db
    DB_USERNAME=root
    DB_PASSWORD=
lalu jalankan `php artisan migrate --seed`.

## Catatan
- Laravel 9 sudah tidak mendapat pembaruan keamanan; cocok untuk belajar/lokal.
- Jika mengubah CSS/JS: `npm install` lalu `npm run build`.
- `ai-service` (Python, opsional): `pip install fastapi uvicorn`, lalu di folder itu `uvicorn main:app --port 8001`.
