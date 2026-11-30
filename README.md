# RentalOutdoor — Platform Rental Alat Outdoor Multi-Tenant

Aplikasi web penyewaan peralatan *outdoor* dan perlengkapan *camping* berbasis **multi-tenant** (*single database, logical tenant isolation*).

Stack: **Laravel 13** · **Livewire 4** · **Tailwind CSS v4** · **MySQL / MariaDB** · **PHPUnit**.

> Basis desain: Artefak SRS, ERD, dan mockup UI/UX v3 (lihat `references/`).

---

## Requirements

| Tool | Versi minimum |
|---|---|
| PHP | 8.3+ (`pdo_mysql`, `mbstring`, `openssl`, `ctype`, `curl`, `fileinfo`, `xml`, `bcmath`) |
| Composer | 2.x |
| Node / npm | 20+ / 10+ |
| MySQL / MariaDB | MySQL 8.0+ atau MariaDB 10.6+ |
| Git | 2.x |

---

## Setup Lokal (Instalasi Bersih)

```bash
git clone https://github.com/faizalharish26-code/Rental-outdoor-multitenant.git
cd Rental-outdoor-multitenant
cp .env.example .env
```

Sesuaikan variabel database di `.env` (contoh: `DB_DATABASE=rental_outdoor_multitenant`), lalu jalankan:

```bash
composer install
php artisan key:generate
npm install
npm run build
php artisan storage:link
php artisan migrate
php artisan db:seed --class=DemoCatalogSeeder
php artisan db:seed --class=CustomerCatalogSeeder
```

### Akun Demo (`DemoCatalogSeeder`)

Semua akun demo memakai password **`DemoOutdoor123!`** dengan peran yang terpisah jelas:

| Peran | Email | Akses |
|---|---|---|
| **Super Admin Platform** | `superadmin@rentaloutdoor.test` | Panel Super Admin (`/admin/dashboard`, kelola tenant, pencairan dana, integrasi, log audit) |
| **Admin Toko (Owner Wisnu)** | `owner.wisnu@example.com` | Panel Admin Toko `demo-wisnu-outdoor` |
| **Admin Toko (Owner Fais)** | `owner.fais@example.com` | Panel Admin Toko `demo-fais-outdoor` |
| **Pelanggan Biasa** | `pelanggan@example.com` | Jelajah katalog, keranjang, checkout, pesanan saya, & ajukan buka toko |

---

## Database Pengujian Terpisah

Pengujian otomatis (`php artisan test`) memakai database terpisah bernama **`rental-outdoor-test`** sesuai [phpunit.xml](phpunit.xml) (tidak menyentuh database development).

Buat database pengujian sekali saja di MySQL/MariaDB:

```sql
CREATE DATABASE IF NOT EXISTS `rental-outdoor-test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka **`http://127.0.0.1:8000`** di browser:
- **Publik / Pelanggan:** `/`, `/toko-outdoor`, `/katalog`, `/t/{tenant}/catalog`, `/rental-cart`, `/checkout`, `/my-orders`, `/mitra/daftar`
- **Admin Toko:** `/tenant/{tenant}/dashboard`, `/products`, `/categories`, `/inventory`, `/orders`, `/profile`, `/staff`, `/reviews`, `/finance`
- **Super Admin Platform:** `/admin/dashboard`, `/admin/tenants`, `/admin/payouts`, `/admin/integrations`, `/admin/audit-logs`

---

## Test & Quality Gate

```bash
php artisan test
php vendor/bin/pint --test
npm run build
```

---

## Batasan Demo Saat Ini
- Pembayaran DP menggunakan **mode simulasi lokal** (`/orders/{order}/payment/simulate`) karena integrasi gateway **Tripay nyata** dan notifikasi **WhatsApp Fonnte** ditunda hingga kredensial produksi/sandbox disiapkan.
