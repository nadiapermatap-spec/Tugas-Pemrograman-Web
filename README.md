# smart-rme

Aplikasi Rekam Medis Elektronik berbasis **Laravel 12** dengan kontrol akses berbasis peran (*registration* dan *doctor*), manajemen master pasien, pendaftaran kunjungan, serta pengisian catatan SOAP yang divalidasi oleh `rust-service`.

## Prasyarat

- PHP `^8.2`
- Composer
- MySQL / MariaDB (`smart_rme`)
- Layanan `rust-service` aktif di `http://127.0.0.1:3000`

## Instalasi

1. Pasang dependensi:
   ```bash
   composer install
   ```
2. Siapkan `.env` dari `.env.example` dan atur koneksi database serta `RUST_URL`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smart_rme
   DB_USERNAME=root
   DB_PASSWORD=

   RUST_URL=http://127.0.0.1:3000
   ```
3. Buat database `smart_rme` di MySQL, lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```
4. Jalankan pengujian:
   ```bash
   php artisan test
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```
