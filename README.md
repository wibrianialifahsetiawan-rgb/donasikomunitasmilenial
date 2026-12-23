# Milenial Digital Donasi

MVP web komunitas donasi berbasis poin sesuai flowchart:

1. Anggota mengajukan top-up melalui transfer ke rekening bendahara.
2. Bendahara memverifikasi bukti transfer.
3. Saldo terverifikasi menjadi poin (1 poin = Rp1).
4. Anggota melakukan pembayaran ke merchant mitra menggunakan poin.
5. Setiap transaksi dibagi:
   - 97% untuk penjual
   - 1% cashback pembeli
   - 2% masuk Dompet Donasi komunitas

## Struktur

- `public/` — halaman publik, dashboard, CSS, JavaScript, API
- `admin/` — dashboard verifikasi bendahara
- `config/` — koneksi database dan konfigurasi
- `database/schema.sql` — struktur database

## Menjalankan

Persyaratan:
- PHP 8.1+
- MySQL/MariaDB
- Apache/Nginx atau PHP built-in server

1. Buat database MySQL bernama `milenial_digital_donasi`.
2. Import `database/schema.sql`.
3. Sesuaikan `config/database.php`.
4. Jalankan:
   `php -S localhost:8000 -t public`
5. Buka `http://localhost:8000`.

Demo:
- Admin/bendahara: `admin@milenialdonasi.test` / `Admin123!`
- Anggota: `anggota@milenialdonasi.test` / `Member123!`

## Catatan penting

Versi ini adalah MVP/demo. Belum terhubung ke bank, payment gateway, atau settlement QRIS sungguhan.
Untuk produksi, gunakan payment gateway/QRIS resmi, webhook yang ditandatangani, audit log, rate limiting, HTTPS, backup database, dan review keamanan.
