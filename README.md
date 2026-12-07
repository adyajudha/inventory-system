# Inventory BIIE

Aplikasi inventaris internal BIIE untuk mengelola stok barang, permintaan barang dari karyawan beserta persetujuannya, dan riwayat pergerakan stok.

## Fitur

- **Master data**: barang (SKU, stok, stok minimum), kategori, departemen, dan satuan.
- **Permintaan barang**: karyawan mengajukan permintaan berisi beberapa barang. Approver mendapat notifikasi, lalu menyetujui atau menolak. Saat disetujui, stok berkurang otomatis dan tercatat sebagai pergerakan stok keluar. Permintaan ditolak bila stok tidak cukup.
- **Pergerakan stok**: barang masuk dicatat manual dan menambah stok. Barang keluar hanya tercatat lewat persetujuan permintaan.
- **Peringatan stok rendah**: barang dengan stok ≤ stok minimum ditandai dan bisa difilter.
- **Konten**: blok teks yang tampil di aplikasi dan bisa diubah dari menu admin.
- **Pengguna & role**: atur role dan departemen pengguna, serta permission tiap role.

## Role

| Role | Akses |
|---|---|
| `super_admin` | Semua fitur |
| `admin` | Semua fitur kecuali pengaturan role |
| `employee` | Membuat dan melihat permintaan barangnya sendiri |

Permission memakai format `{Ability}:{Entity}`, misalnya `Update:Item` atau `Approve:ItemRequest`, dan dibuat oleh `RoleAndPermissionSeeder`.

## Teknologi

- PHP 8.3+, Laravel 13
- Blade dengan Bootstrap 5 (via CDN), tanpa build step: tidak perlu Node.js atau npm
- [spatie/laravel-permission](https://spatie.be/docs/laravel-permission) untuk role dan permission
- Pest 4 untuk testing
- MySQL, atau SQLite untuk pengembangan lokal

## Instalasi

```bash
git clone https://github.com/adyajudha/inventory-biie.git
cd inventory-biie
composer setup
```

`composer setup` memasang dependensi, membuat `.env` dari `.env.example`, membuat app key, dan menjalankan migrasi.

`.env.example` memakai SQLite. Untuk MySQL, buat database lalu ubah `.env` sebelum menjalankan migrasi:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biie_inventory
DB_USERNAME=root
DB_PASSWORD=
```

Isi data awal:

```bash
php artisan db:seed
```

Seeder selalu membuat departemen, role, permission, dan blok konten. Jika `APP_ENV=local`, seeder juga membuat akun demo, contoh barang (termasuk yang stoknya rendah), dan contoh permintaan.

## Menjalankan

```bash
composer dev
```

Buka `http://localhost:8000`. Aplikasi ada di `/admin`.

Akun demo (hanya di lingkungan `local`), semuanya dengan password `password`:

| Email | Role |
|---|---|
| `superadmin@example.com` | super_admin |
| `admin@example.com` | admin |
| `employee@example.com` | employee |

## Testing

```bash
php artisan test --compact
```

Format kode PHP dengan Laravel Pint sebelum commit:

```bash
vendor/bin/pint --dirty
```

## Struktur singkat

| Lokasi | Isi |
|---|---|
| `routes/web.php` | Semua route; halaman aplikasi di bawah `/admin` (nama route `admin.*`) |
| `app/Http/Controllers` | Controller per entitas |
| `app/Actions/ApproveItemRequestAction.php` | Logika persetujuan permintaan dan pengurangan stok |
| `app/Policies` | Otorisasi per entitas |
| `resources/views` | View Blade per entitas (`index`, `create`, `edit`, `show`, `_form`) |
| `resources/views/components` | Komponen Blade yang dipakai ulang |
| `public/css/app.css`, `public/js/app.js` | CSS dan JavaScript kustom |
