# SAHAJA Store

Katalog aplikasi Android (APK), Windows (EXE), dan arsip (ZIP) komunitas SAHAJA yang dibangun dengan **Laravel 12**, **SQLite WAL**, **Blade + Alpine.js + Tailwind CSS**, **SSO SAHAJA ID**, dan notifikasi moderasi **TempMail v3.4.1**.

- **Domain**: https://store.sahaja-ai.my.id
- **Model File**: Link-only (`download_url` ke Cloud SAHAJA atau tautan eksternal)
- **Target Server**: i386 (PHP 8.2.35, 2GB RAM, tanpa Node.js / Docker)

## Fitur Utama

1. **Katalog Publik**: Daftar aplikasi `approved`, pencarian, filter kategori, sort (terbaru/populer), tampilan grid/list, halaman detail `/apps/{slug}`, dan redirect unduhan `/apps/{slug}/download` (rate-limit `30/menit`).
2. **SSO SAHAJA ID**: Login via OAuth2 Authorization Code Flow (`Socialite::driver('sahaja_id')`) + deteksi admin otomatis (`is_admin` dari `/api/user` atau whitelist `STORE_ADMIN_EMAILS`).
3. **Dashboard Pengguna**: Halaman "Aplikasi Saya" (`/dashboard`), form unggah link (`/upload`, rate-limit `10/jam`), edit (mengubah `download_url` pada app `approved` mengembalikan status ke `pending`), dan soft delete.
4. **Admin Moderasi**: Dashboard statistik + monitor disk (i386-safe), moderasi Approve / Reject / Take Down / Restore / Hard Delete, audit log persisten, dan daftar pengguna.
5. **Notifikasi TempMail v3.4.1**: Reject & Take Down mengirim email non-blocking ke inbox `{username}@sahaja-ai.my.id` melalui `/api/internal/ensure-permanent-mailbox` dan `/api/internal/notify`.

## Pengembangan Lokal (Laptop)

```powershell
composer install
npm install
npm run build
php artisan migrate
php artisan test
```

> **Penting**: Node.js tidak tersedia di server. Selalu jalankan `npm run build` di laptop dan commit folder `public/build` sebelum `git push`.

## SOP Update di Server

```bash
cd /var/www/sahaja-store
git pull origin main
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl reload php8.2-fpm
```
