# CircumCare — AGENTS.md

Laravel 12 app: circumcision clinic booking CRM (Indonesia).  
PHP 8.2+, MySQL, Tailwind 4, Alpine.js 3, Midtrans Snap, Fonnte WhatsApp.

## Quick start

```bash
composer setup          # full first-time setup
composer dev            # concurrent: serve, queue:listen, pail logs, Vite HMR
npm run build           # Vite production build
```

## Commands

| Command | What it does |
|---|---|
| `composer test` | `artisan config:clear` then `artisan test` (NOT raw `phpunit`) |
| `composer dev` | Runs 5 processes via `concurrently`: `artisan serve`, `queue:listen --tries=1`, `schedule:work`, `pail --timeout=0`, `npm run dev` |
| `npm run dev` | Vite dev server only |
| `artisan appointments:send-reminders` | Sends H-1 WhatsApp reminders (scheduled daily 07:00 Asia/Jakarta) |

## Architecture

- **Auth**: Custom `UserAuthController` (not Laravel Breeze/Jetstream). Roles: `super_admin`, `admin`, `user`.
- **Middleware**: `admin` (role check) and `user` (role check) aliases registered in `bootstrap/app.php`.
- **Layouts** in `resources/views/layouts/`: `app.blade.php` (public), `user.blade.php`, `admin.blade.php`.
- **Booking flow**: Branch → Doctor → Date/time slot → Treatment method → Patient data → Midtrans Snap (30% DP) → Payment → Confirmed.
  - Midtrans webhook at `POST /payment/notification` (no auth).
  - Status polled client-side via `GET /booking/{code}/check-status` (also calls Midtrans API).
- **Queue/Cache/Session**: all use `database` driver.
- **Scheduler**: `appointments:send-reminders` daily at 00:00 Asia/Jakarta.
- **Export**: appointment CSV via `GET /admin/export/appointments`.

## Key models

- `Appointment` — booking_code format `CC-YYYYMMDD-NNNN`, statuses: `pending|confirmed|in_progress|done|cancelled`. DP = 30% of treatment price.
- `Doctor` — has JSON `branch_ids` (multi-branch), `work_days`, `work_start`/`work_end`.
- `TreatmentMethod` — replaces old hardcoded `METHODS` const. Fallback in `getMethodLabelAttribute()`.
- `Payment` — tracks Midtrans `order_id`, `transaction_id`, `midtrans_response` (JSON).

## Third-party services

- **Midtrans** — config at `config/services.php` key `midtrans`. Snap SDK for DP payment. Notification handled in `MidtransService`.
- **Fonnte** — config at `config/services.php` key `fonnte`. Custom service class (`WhatsAppService`), not a package. Sends booking confirmations, reminders, post-care instructions.
- **barryvdh/laravel-dompdf** — available for PDF generation.

## Testing

- PHPUnit 11.x with `tests/Unit` and `tests/Feature`.
- Run via `composer test` (includes `config:clear`).
- Uses SQLite `:memory:` (see `phpunit.xml`).

## Gotchas

- `composer test` runs `artisan config:clear` before tests — don't skip it.
- Booking landing at `/booking` checks `auth()->user()->isUser()` to decide redirect. Unauthenticated users see a landing page (not redirected to login).
- Admin role check uses `in_array($role, ['super_admin', 'admin'])`; a plain `doctor` role exists in migration but is not used by middleware currently.
- `Doctor->branch_ids` is JSON. Filtering uses 3 fallback methods (`whereJsonContains`, raw `JSON_CONTAINS`, `LIKE`).
- Treatment methods now come from DB (`treatment_methods` table) but old appointments may still reference the legacy `METHODS` const via `method` column.
- `config/services.php` holds midtrans + fonnte config (not separate config files).
