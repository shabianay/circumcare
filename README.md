# CircumCare

**CircumCare** adalah sistem manajemen klinik sunat (sirkumsisi) berbasis web yang dibangun dengan Laravel 12. Sistem ini mencakup booking online, pembayaran DP via Midtrans Snap, pengingat WhatsApp otomatis, dan dashboard admin yang lengkap.

Dikembangkan untuk klinik di Indonesia dengan fitur multi-cabang, multi-dokter, dan berbagai metode tindakan sunat.

## Fitur

### Booking Online
- Pilih cabang, dokter, tanggal & waktu
- Pilih metode tindakan (treatment method)
- Validasi kupon diskon
- Pembayaran DP 30% via Midtrans Snap
- Cek status booking secara real-time
- Reschedule dan pembatalan dari dashboard user

### WhatsApp Notifications (Fonnte)
- Konfirmasi booking setelah DP dibayar
- Pengingat H-1 (queue:work + scheduler)
- Instruksi perawatan pasca-sunat
- Pengingat pembayaran sisa

### Admin Dashboard
- Manajemen janji temu (CRUD, ubah status, reschedule, kirim pengingat)
- Manajemen pasien
- Manajemen dokter (multi-cabang via JSON, jadwal kerja, off-day)
- Manajemen cabang
- Manajemen metode tindakan
- Manajemen kupon diskon
- Manajemen artikel (blog)
- Manajemen review/testimonial
- Blokir jadwal dokter
- Laporan & export CSV
- Export appointments ke CSV
- Log aktivitas (audit log)
- Pengaturan sistem

### User Dashboard
- Riwayat janji temu
- Detail & status booking
- Pembatalan & reschedule
- Kirim review
- Download instruksi perawatan (PDF via Dompdf)
- Download rekam medis

### Auth
- Registrasi & login user
- Forgot/reset password
- Role: `super_admin`, `admin`, `user`

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Database**: MySQL, queue & cache via database driver
- **Frontend**: Tailwind CSS 4, Alpine.js 3, Vite
- **Payment**: Midtrans Snap (DP 30%)
- **WhatsApp**: Fonnte API
- **PDF**: barryvdh/laravel-dompdf
- **Testing**: PHPUnit 11.x (SQLite :memory:)

## Struktur Database

- `branches` — cabang klinik (JSON `open_days`)
- `doctors` — dokter (JSON `branch_ids`, `work_days`, `work_start/end`)
- `patients` — data pasien
- `appointments` — janji temu dengan kode unik `CC-YYYYMMDD-NNNN`, status: `pending|confirmed|in_progress|done|cancelled`
- `payments` — transaksi Midtrans (menyimpan `midtrans_response` JSON)
- `treatment_methods` — metode tindakan (sekarang dari DB, tidak hardcoded)
- `reviews` — testimonial pasien
- `coupons` — kode diskon
- `articles` — blog/artikel
- `doctor_off_days` — hari libur dokter
- `audit_logs` — log aktivitas admin
- `settings` — pengaturan sistem key-value

## Quick Start

```bash
composer setup          # Install dependencies, copy .env, generate key, migrate, build assets
composer dev            # Serve, queue:listen, schedule:work, pail logs, Vite HMR
npm run build           # Build assets for production
```

## Testing

```bash
composer test           # config:clear + artisan test
```

## Commands

| Command | Deskripsi |
|---|---|
| `composer setup` | Instalasi pertama (composer install, .env, key generate, migrate, npm, build) |
| `composer dev` | Jalankan 5 proses: serve, queue, scheduler, pail, Vite HMR |
| `npm run dev` | Vite dev server saja |
| `npm run build` | Build assets produksi |
| `php artisan appointments:send-reminders` | Kirim pengingat WhatsApp H-1 (dijadwalkan setiap 00:00 Asia/Jakarta) |

## Booking Flow

1. Landing page → pilih cabang
2. Pilih dokter tersedia
3. Pilih tanggal & slot waktu
4. Pilih metode tindakan
5. Isi data pasien
6. Konfirmasi & bayar DP 30% via Midtrans Snap
7. Webhook Midtrans memproses notifikasi
8. Status dicek via polling `GET /booking/{code}/check-status`
9. Admin dapat ubah status, kirim pengingat, kelola pembayaran sisa

## License

MIT
