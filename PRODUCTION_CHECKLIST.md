# 🚀 Production Readiness Checklist - WarungPintar

Gunakan daftar ini sebagai panduan akhir sebelum mempublikasikan website ke server live (VPS/CPanel/Hosting).

## 🛡️ Keamanan (Security)
- [ ] **APP_DEBUG=false**: Pastikan ini diatur ke `false` di file `.env` produksi.
- [ ] **APP_ENV=production**: Ubah environment ke `production`.
- [ ] **HTTPS**: Gunakan SSL (Let's Encrypt atau Cloudflare) dan pastikan semua rute menggunakan HTTPS.
- [ ] **Secure Session**: Atur `SESSION_SECURE_COOKIE=true` jika menggunakan HTTPS.
- [ ] **API Keys**: Pastikan `GOOGLE_CLIENT_ID` dan `SECRET` menggunakan kredensial produksi (bukan kredensial testing).
- [ ] **Database**: Gunakan password database yang kuat dan unik. Jangan gunakan 'root' tanpa password.

## ⚡ Performa (Performance)
- [ ] **Optimasi Config**: Jalankan `php artisan config:cache`.
- [ ] **Optimasi Rute**: Jalankan `php artisan route:cache`.
- [ ] **Optimasi View**: Jalankan `php artisan view:cache`.
- [ ] **Build Aset**: Jalankan `npm run build` untuk memproses CSS/JS (Vite).
- [ ] **Autoload Optimasi**: Jalankan `composer install --optimize-autoloader --no-dev`.

## 📂 File & Storage
- [ ] **Storage Link**: Jalankan `php artisan storage:link` di server produksi.
- [ ] **Permissions**: Pastikan folder `storage` dan `bootstrap/cache` memiliki izin tulis (writable) oleh web server.

## ⚠️ Isu Penting untuk Skalabilitas
> [!WARNING]
> **Tenancy Check**: Saat ini aplikasi dirancang untuk satu warung besar. Jika Anda berencana memiliki banyak pemilik warung yang terdaftar, data mereka (Menu & Transaksi) saat ini masih tercampur. Jika ingin dipisah, diperlukan penambahan kolom `user_id` di database.

## 🛠️ Langkah Deployment (Urutan)
1. Upload file ke server.
2. Edit `.env` sesuai kredensial server.
3. `composer install --no-dev --optimize-autoloader`.
4. `php artisan migrate --force`.
5. `php artisan storage:link`.
6. `npm install && npm run build`.
7. `php artisan config:cache && php artisan route:cache`.
