# Dokumen Desain UI/UX — Aplikasi Inventaris (Inventory)

## Informasi Dokumen

| Atribut | Keterangan |
|---|---|
| Nomor dokumen | UIUX-INV-001 |
| Versi | 1.5 |
| Tanggal | 8 Desember 2026 |
| Penyusun | (nama penyusun) |
| Status | Draft untuk review |
| Dokumen terkait | `docs/urs.md` (URS-INV-001), `docs/design.md` (Dokumen Desain teknis) |
| Aset gambar | `docs/uiux/screenshots/` (screenshot layar), `docs/uiux/design-system/` (palet, tipografi, komponen) |

### Riwayat revisi

| Versi | Tanggal | Perubahan | Oleh |
|---|---|---|---|
| 1.0 | 8 Desember 2026 | Versi pertama: riset pengguna, arsitektur informasi, user flow, design system, spesifikasi layar, audit aksesibilitas, evaluasi heuristik, dan rekomendasi | (nama penyusun) |
| 1.1 | 8 Desember 2026 | Perbaikan F-01 (pagination), F-02 dan F-03 (layout responsif untuk mobile, tablet, dan TV). Screenshot diambil ulang dari versi terbaru dan screenshot yang tidak lagi sesuai dihapus; screenshot mobile versi 1.0 diganti karena dirender pada lebar sekitar 500px lalu terpotong menjadi 390px. Bagian 6.3, 10, 12, dan 13 diperbarui. | (nama penyusun) |
| 1.2 | 8 Desember 2026 | Perbaikan F-04 (stok dan satuan tampil di form permintaan, plus peringatan bila Qty melebihi stok), F-05 (warna angka pending), dan F-06 (warna label grup menu). Semua screenshot dan gambar design system diambil ulang. Bagian 3.3, 7.2, 7.7, 11.1, 12, dan 13 diperbarui. | (nama penyusun) |
| 1.3 | 8 Desember 2026 | Perbaikan F-15 (tab filter status di daftar permintaan dengan default Pending untuk Admin, plus kolom stok dan peringatan stok kurang di detail permintaan) dan F-19 (notifikasi ke pemohon saat permintaan disetujui atau ditolak). Screenshot daftar dan detail permintaan diambil ulang; dua screenshot baru. Bagian 1.3, 3.3, 5.3, 7.2, 7.6, 7.8, 12, 13, dan 16 diperbarui. | (nama penyusun) |
| 1.4 | 8 Desember 2026 | Perbaikan semua temuan tersisa: F-07 (warna primary `#1b7423`), F-08 (modal konfirmasi), F-09 (nama field yang mudah dipahami di pesan validasi), F-10 (ringkasan error satu kalimat), F-11 (checkbox dan ring fokus hijau), F-12 (pesan grafik kosong), F-13 (menu `Stock Movements`), F-14 (`Remove` disembunyikan bila hanya satu baris), F-16 (tombol `Saving…` saat submit), F-17 (breadcrumb), dan F-18 (urutan `My Recent Requests`). Semua screenshot dan gambar design system diambil ulang; dua screenshot modal ditambahkan. Bagian 4, 5, 6, 7, 8, 9, 11, 12, 13, dan 16 diperbarui. | (nama penyusun) |
| 1.5 | 8 Desember 2026 | Tindak lanjut catatan aksesibilitas Bagian 11 sebagai temuan F-20 sampai F-23: field yang error ditandai `aria-invalid`, `aria-describedby`, dan border merah; penanda wajib dibacakan sebagai "(required)"; ikon lonceng dan tombol ✓ diberi `aria-label`; teks sekunder menjadi `#565e64`; baris permintaan dipulihkan setelah error validasi. Semua screenshot diambil ulang; satu screenshot baru. | (nama penyusun) |

## 1. Pendahuluan

### 1.1 Tujuan dokumen

Dokumen ini menjelaskan desain antarmuka (UI) dan pengalaman pengguna (UX) Aplikasi Inventaris: siapa penggunanya, bagaimana informasi disusun, bagaimana alur kerja tiap role, aturan visual yang dipakai, spesifikasi setiap layar, serta hasil evaluasi dan rekomendasi perbaikan.

Dokumen ini menjadi acuan bersama bagi:

- **Pemilik produk dan pihak peminta**, untuk memahami dan menyetujui pengalaman yang akan diterima pengguna.
- **Developer**, untuk membangun atau mengubah layar tanpa keluar dari pola yang sudah ada.
- **Penguji (QA/UAT)**, untuk mengetahui perilaku layar yang diharapkan, termasuk kondisi kosong, error, dan sukses.

URS menjawab *apa* yang dibutuhkan, Dokumen Desain teknis menjawab *bagaimana sistem dibangun*, dan dokumen ini menjawab *bagaimana sistem terlihat dan terasa saat dipakai*.

### 1.2 Ruang lingkup

- Seluruh layar aplikasi versi 1.0: autentikasi, dashboard, master data (barang, kategori, departemen, satuan), permintaan barang, pergerakan stok, blok konten, pengguna, dan role.
- Platform utama: browser desktop/laptop dengan layar minimal 1366×768 (NFR-13). Perilaku di layar kecil dibahas di Bagian 10 sebagai rekomendasi.
- Bahasa antarmuka: Inggris (NFR-14). Dokumen ini ditulis dalam Bahasa Indonesia dan mengutip label UI apa adanya dalam bahasa Inggris.

### 1.3 Metode

1. **Audit antarmuka** versi 1.0 yang sudah berjalan, dari kode Blade, CSS, dan komponen.
2. **Screenshot dari aplikasi nyata** dengan data demo (akun `superadmin`, `admin`, `employee`). Data barang memakai teks acak dari seeder, jadi nama barang tidak bermakna. Tiga screenshot memakai contoh isi dengan markup komponen yang sama karena data demo tidak memilikinya: dropdown notifikasi Admin, dropdown notifikasi keputusan untuk Employee, dan detail permintaan dengan stok kurang. Screenshot mobile dan tablet diambil di dalam iframe selebar 390px dan 768px agar lebarnya sama persis dengan perangkat.
3. **Evaluasi heuristik** berdasarkan 10 heuristik kegunaan Nielsen.
4. **Pengukuran kontras warna** berdasarkan WCAG 2.1 level AA.

### 1.4 Istilah

| Istilah | Arti |
|---|---|
| Persona | Gambaran fiktif yang mewakili satu kelompok pengguna nyata |
| User flow | Urutan langkah dan keputusan pengguna untuk menyelesaikan satu tugas |
| Design system | Kumpulan aturan visual (warna, tipografi, spasi) dan komponen yang dipakai ulang |
| State | Kondisi tampilan layar: kosong, berisi, error, sukses, tidak berhak |
| Flash message | Pesan singkat di atas halaman setelah suatu aksi (sukses, peringatan, error) |
| WCAG | Web Content Accessibility Guidelines, standar aksesibilitas web |
| Severity | Tingkat keparahan temuan: Kritis, Tinggi, Sedang, Rendah |

## 2. Prinsip Desain

| No | Prinsip | Penerapan |
|---|---|---|
| P1 | **Jelas lebih dulu, baru indah** | Tabel padat dan rapi, label lugas, tanpa dekorasi yang tidak membawa informasi. |
| P2 | **Status selalu terlihat** | Status permintaan, stok rendah, dan jumlah pending ditandai dengan warna dan badge yang konsisten di semua layar. |
| P3 | **Satu layar, satu tugas** | Setiap entitas memakai pola `index` (daftar), `create`/`edit` (form), dan `show` (detail). |
| P4 | **Tampilkan hanya yang boleh dipakai** | Menu dan tombol aksi hanya muncul bila user punya permission, sehingga Employee melihat antarmuka yang sederhana. |
| P5 | **Aman secara default** | Aksi yang mengubah stok atau menghapus data selalu dikonfirmasi, dan data yang masih dipakai tidak bisa dihapus. |
| P6 | **Konsisten dengan Bootstrap 5** | Memakai pola dan kelas Bootstrap yang sudah dikenal developer, ditambah token warna brand di `public/css/app.css`. |

## 3. Riset Pengguna

### 3.1 Persona

**Persona 1 — Rina, Employee (Staf Administrasi Keuangan)**

| Aspek | Keterangan |
|---|---|
| Peran sistem | `employee` |
| Konteks | Memakai laptop kantor, membuka aplikasi beberapa kali per bulan saat butuh alat tulis atau perlengkapan. |
| Tujuan | Mengajukan permintaan barang dengan cepat dan tahu kapan disetujui. |
| Frustrasi | Harus menanyakan langsung ke gudang apakah barang tersedia dan apakah permintaannya sudah diproses. |
| Kebutuhan dari UI | Form pendek, status permintaan yang jelas, riwayat permintaan sendiri di dashboard. |
| Tingkat kemahiran | Pengguna awam; tidak hafal menu. |

**Persona 2 — Budi, Admin (Inventory Manager / Staf Gudang)**

| Aspek | Keterangan |
|---|---|
| Peran sistem | `admin` |
| Konteks | Membuka aplikasi setiap hari di komputer gudang; memproses permintaan dan mencatat barang masuk. |
| Tujuan | Memproses permintaan pending secepatnya, menjaga stok tidak habis, dan mencatat barang masuk dengan benar. |
| Frustrasi | Permintaan menumpuk tanpa urutan prioritas; baru tahu stok habis saat ada yang meminta. |
| Kebutuhan dari UI | Notifikasi permintaan baru, daftar yang bisa difilter dan diurutkan, penanda stok rendah yang mencolok. |
| Tingkat kemahiran | Pengguna rutin; mengandalkan kecepatan dan pola yang konsisten. |

**Persona 3 — Andi, Super Admin (Staf IT)**

| Aspek | Keterangan |
|---|---|
| Peran sistem | `super_admin` |
| Konteks | Membuka aplikasi sesekali untuk mengatur pengguna, role, permission, dan blok konten. |
| Tujuan | Memberi akses yang tepat kepada setiap pengguna tanpa membuka celah keamanan. |
| Frustrasi | Pengaturan permission yang sulit dibaca; risiko salah memberi akses. |
| Kebutuhan dari UI | Daftar permission yang dikelompokkan per entitas, perubahan role yang jelas dan aman. |
| Tingkat kemahiran | Mahir teknis. |

### 3.2 Tugas utama per role

| Tugas | Role | Frekuensi | Prioritas desain |
|---|---|---|---|
| Mengajukan permintaan barang | Employee | Mingguan–bulanan | Tinggi |
| Memantau status permintaan sendiri | Employee | Setelah mengajukan | Tinggi |
| Menyetujui atau menolak permintaan | Admin | Harian | Tinggi |
| Memantau stok rendah | Admin | Harian | Tinggi |
| Mencatat barang masuk | Admin | Mingguan | Sedang |
| Mengelola master data | Admin | Jarang | Sedang |
| Mengelola user, role, permission | Super Admin | Jarang | Sedang |
| Mengubah blok konten | Admin, Super Admin | Jarang | Rendah |

### 3.3 User journey map

Skor 1 (frustrasi) sampai 5 (puas) menggambarkan perasaan pengguna di setiap langkah pada versi terbaru; tanda (v1.x) menunjukkan langkah yang membaik sejak versi 1.0.

**Employee mengajukan permintaan barang**

| Tahap | Langkah | Skor | Catatan |
|---|---|---|---|
| Mengajukan | Login | 4 | Form login sederhana |
| Mengajukan | Membuka Item Requests lalu `+ New Request` | 4 | Menu hanya berisi yang relevan untuk Employee |
| Mengajukan | Memilih barang dan jumlah | 3 | Daftar barang panjang tanpa pencarian |
| Mengajukan | Melihat stok yang tersedia | 4 | Stok dan satuan tampil di setiap pilihan barang; peringatan muncul bila Qty melebihi stok (v1.2) |
| Mengajukan | `Submit request` | 4 | Langsung diarahkan ke detail dengan status Pending |
| Menunggu | Melihat status di dashboard | 4 | Kartu `My pending requests` dan tabel riwayat |
| Menunggu | Menerima kabar keputusan | 4 | Notifikasi masuk saat disetujui atau ditolak, lengkap dengan alasan penolakan (v1.3) |
| Hasil | Melihat status Approved atau Rejected | 4 | Badge berwarna jelas |
| Hasil | Membaca alasan penolakan | 3 | Alasan ada di detail, tidak di daftar |

**Admin memproses permintaan**

| Tahap | Langkah | Skor | Catatan |
|---|---|---|---|
| Mengetahui | Menerima notifikasi permintaan baru | 5 | Badge merah di lonceng, link langsung ke detail |
| Mengetahui | Membuka daftar Item Requests | 4 | Langsung terbuka di tab Pending, jumlah per status terlihat (v1.3) |
| Memeriksa | Membuka detail permintaan | 4 | Informasi lengkap dalam satu kartu |
| Memeriksa | Melihat stok saat ini | 4 | Kolom `In stock` dan peringatan stok kurang di detail permintaan (v1.3) |
| Memutuskan | Approve, stok berkurang otomatis | 5 | Satu klik dan satu konfirmasi |
| Memutuskan | Reject dengan alasan | 4 | Panel alasan muncul di halaman yang sama |

Pada versi 1.0 langkah dengan skor terendah (2) adalah Employee yang tidak mendapat kabar saat permintaannya diputuskan dan Admin yang harus berpindah halaman untuk mengecek stok. Keduanya diperbaiki di versi 1.3 (F-15 dan F-19), setelah stok di form permintaan diperbaiki di versi 1.2 (F-04). Langkah yang masih bernilai 3 adalah memilih dari daftar barang yang panjang dan membaca alasan penolakan yang hanya ada di detail; alasan kini juga ikut di notifikasi.

## 4. Arsitektur Informasi

### 4.1 Sitemap

```mermaid
flowchart LR
    Login[Login] --> Dash[Dashboard]
    Register[Register] --> Dash
    Dash --> Req[Inventory Requests]
    Dash --> MD[Master Data]
    Dash --> Stock[Stock]
    Dash --> CMS[CMS]
    Dash --> UM[User Management]
    Req --> ReqIdx[Item Requests: daftar]
    ReqIdx --> ReqNew[New Request]
    ReqIdx --> ReqShow[Detail: Approve atau Reject]
    MD --> Items[Items]
    MD --> Cat[Categories]
    MD --> Dept[Departments]
    MD --> Uom[Units of Measure]
    Items --> ItemCRUD[Daftar, Tambah, Detail, Edit]
    Stock --> SM[Stock Movements: daftar]
    SM --> SMNew[Record Stock In]
    SM --> SMShow[Detail pergerakan]
    CMS --> CB[Content Blocks]
    UM --> Users[Users: daftar dan edit role]
    UM --> Roles[Roles: edit permission]
```

### 4.2 Navigasi per role

Menu sidebar dibentuk dari permission. Grup yang semua isinya tidak boleh diakses tidak ditampilkan.

| Grup menu | Item menu | super_admin | admin | employee |
|---|---|---|---|---|
| — | Dashboard | Ya | Ya | Ya |
| Inventory Requests | Item Requests | Ya | Ya | Ya (milik sendiri) |
| Master Data | Items, Categories, Departments, Units of Measure | Ya | Ya | Tidak |
| Stock | Stock Movements | Ya | Ya | Tidak |
| CMS | Content Blocks | Ya | Ya | Tidak |
| User Management | Users | Ya | Ya | Tidak |
| User Management | Roles | Ya | Tidak | Tidak |

### 4.3 Pola halaman

| Pola | URL | Isi |
|---|---|---|
| Daftar (`index`) | `/admin/{entitas}` | Header halaman, pencarian atau filter, tombol tambah, tabel, pagination |
| Tambah (`create`) | `/admin/{entitas}/create` | Form di dalam kartu, tombol simpan dan Cancel |
| Detail (`show`) | `/admin/{entitas}/{id}` | Header dengan aksi Edit atau Delete, kartu berisi pasangan label dan nilai |
| Ubah (`edit`) | `/admin/{entitas}/{id}/edit` | Form yang sama dengan `create` (partial `_form`), terisi data lama |

## 5. User Flow

### 5.1 Login

```mermaid
flowchart TD
    A[Buka aplikasi] --> B{Sudah login?}
    B -- Ya --> D[Dashboard]
    B -- Tidak --> C[Halaman Login]
    C --> E[Isi email dan password]
    E --> F{Valid?}
    F -- Tidak --> G[Pesan error di bawah field, email tetap terisi]
    G --> E
    F -- Ya --> D
```

### 5.2 Employee mengajukan permintaan

```mermaid
flowchart TD
    A[Dashboard] --> B[Item Requests]
    B --> C[New Request]
    C --> D[Pilih barang dan isi Qty]
    D --> E{Perlu barang lain?}
    E -- Ya --> F[Klik Add item] --> D
    E -- Tidak --> G[Isi Justification jika perlu]
    G --> H[Submit request]
    H --> I{Valid?}
    I -- Tidak --> J[Pesan error, isi form dipertahankan] --> D
    I -- Ya --> K[Detail permintaan, status Pending]
    K --> L[Admin menerima notifikasi]
```

### 5.3 Admin memproses permintaan

```mermaid
flowchart TD
    A[Notifikasi atau tab Pending di Item Requests] --> B[Detail permintaan Pending, cek kolom In stock]
    B --> C{Keputusan}
    C -- Approve --> D[Modal Approve request: ringkasan barang dan jumlah]
    D --> E{Stok cukup dan masih Pending?}
    E -- Ya --> F[Status Approved, stok berkurang, flash sukses]
    E -- Tidak --> G[Flash error: stok kurang atau sudah diputuskan]
    C -- Reject --> H[Panel Reason terbuka]
    H --> I[Isi alasan lalu Confirm rejection]
    I --> J[Status Rejected, alasan tampil di detail]
    F --> K[Pemohon menerima notifikasi keputusan]
    J --> K
```

### 5.4 Mencatat barang masuk

```mermaid
flowchart TD
    A[Stock Movements] --> B[Record Stock In]
    B --> C[Pilih Item, isi Quantity, Date received, Note]
    C --> D{Valid?}
    D -- Tidak --> E[Pesan error di bawah field] --> C
    D -- Ya --> F[Pergerakan In tercatat, stok bertambah]
    F --> G[Kembali ke daftar dengan flash sukses]
```

### 5.5 Menghapus data master

```mermaid
flowchart TD
    A[Detail data] --> B[Klik Delete]
    B --> C[Modal Delete: This cannot be undone]
    C -- Cancel --> A
    C -- Delete --> D{Masih dipakai data lain?}
    D -- Ya --> E[Flash error, data tidak dihapus]
    D -- Tidak --> F[Data terhapus, kembali ke daftar dengan flash sukses]
```

## 6. Design System

Seluruh token visual didefinisikan di `public/css/app.css` di atas Bootstrap 5.3 (CDN). Tidak ada build step; perubahan token langsung berlaku setelah browser di-refresh.

### 6.1 Warna

![Palet warna](uiux/design-system/palette.png)

*Gambar 1. Palet warna brand dan warna semantik.*

| Token | Nilai | Pemakaian |
|---|---|---|
| `--brand-700` / `--bs-primary` | `#1b7423` | Tombol utama, link, header kolom yang bisa diurutkan, pagination aktif, checkbox tercentang, ring fokus (v1.4; sebelumnya `--brand-600`) |
| `--brand-800` | `#285942` | Hover dan active tombol serta link, logo dan brand mark |
| `--brand-600` | `#078c03` | Aksen di logo saja; tidak dipakai untuk teks karena kontrasnya 4,41 |
| `--brand-50` | `#f0f7ec` | Latar menu aktif, notifikasi belum dibaca |
| Success `#198754` | Bootstrap | Approved, Active, In, stok aman |
| Danger `#dc3545` | Bootstrap | Rejected, Out, stok rendah, Delete, error |
| Warning `#ffc107` | Bootstrap | Pending, banner stok rendah, filter Low stock aktif |
| Secondary `#565e64` | `--bs-secondary-color`, `--bs-secondary-rgb` | Teks sekunder dan badge Inactive (v1.5; bawaan Bootstrap `#6c757d` kurang kontras di latar abu-abu dan merah muda). Tombol sekunder dan label grup menu tetap `#6c757d` di atas putih (4,69). |
| Page background `#f8f9fa` | `body` | Latar seluruh halaman |
| Surface `#ffffff` | `bg-white` | Kartu, sidebar, topbar |

Aturan pemakaian:

- Hijau brand hanya untuk aksi utama dan elemen interaktif. Jangan dipakai untuk status, karena status memakai warna semantik.
- Merah selalu berarti masalah atau aksi destruktif. Kuning selalu berarti menunggu atau perlu perhatian.
- Status tidak boleh hanya mengandalkan warna. Badge selalu berisi teks (misalnya `Pending`), dan baris stok rendah juga memakai badge angka merah.

### 6.2 Tipografi

![Skala tipografi](uiux/design-system/typography.png)

*Gambar 2. Skala tipografi.*

- Font: **Instrument Sans** (Google Fonts), dengan fallback `system-ui, -apple-system, Segoe UI, Roboto, sans-serif`.
- Berat yang dipakai: 400 (teks), 500 (nama barang, menu), 600 (judul, angka).
- Isi tabel dan menu memakai ukuran `small` (14px) agar data padat tetap terbaca. Input form tetap 16px.

### 6.3 Layout, grid, dan spasi

| Elemen | Ukuran | Keterangan |
|---|---|---|
| Sidebar | Lebar 16rem (256px) | Mulai 992px (`lg`) tampil tetap di kiri dan tidak ikut ter-scroll; di bawah 992px menjadi menu geser (offcanvas) yang dibuka dengan tombol ☰ di topbar |
| Topbar | Tinggi 4rem (64px) | Notifikasi dan menu user di kanan |
| Area konten | Lebar maksimum 72rem, rata tengah; 96rem mulai 1920px | Padding horizontal 16, 24, dan 48px sesuai lebar layar |
| Skala TV | Ukuran huruf dasar 16px; 17px mulai 1920px, 20px mulai 2560px, 28px mulai 3840px | Semua ukuran Bootstrap memakai rem, jadi seluruh UI ikut membesar |
| Form standar | Lebar maksimum 42rem (672px) | Form barang, permintaan, detail |
| Form pendek | Lebar maksimum 32rem (512px) | Record Stock In |
| Kartu | Border 1px, radius 0.5rem (`rounded-3`), padding 24px (`p-4`) | Semua kartu, tabel, dan form |
| Jarak antar blok | 16px (`mt-3`/`g-3`) atau 24px (`mt-4`/`gap-4`) | Spasi kelipatan 4px dari Bootstrap |
| Grid | 12 kolom Bootstrap | Statistik dashboard 3 kolom, grafik 2 kolom, form 2 kolom di `sm` ke atas |

### 6.4 Komponen

![Komponen UI](uiux/design-system/components.png)

*Gambar 3. Komponen UI yang dipakai ulang.*

| Komponen | File Blade | Varian | Aturan pemakaian |
|---|---|---|---|
| Button | `components/button.blade.php` | primary, secondary (outline), danger | Satu tombol primary per area aksi. Danger hanya untuk Delete dan Reject. |
| Link button | `components/link-button.blade.php` | primary, secondary | Navigasi yang tampil seperti tombol, misalnya `+ New Item` dan `Cancel`. |
| Badge | `components/badge.blade.php` | success, danger, warning, gray | Status dan angka stok. Selalu berisi teks. |
| Flash messages | `components/flash-messages.blade.php` | success, warning, error, ringkasan error validasi | Ditampilkan otomatis di atas konten. Bisa ditutup. Error validasi hanya satu kalimat (`Please fix 3 fields below.`); pesannya tampil di bawah setiap field (v1.4). |
| Page header | `components/page-header.blade.php` | dengan atau tanpa breadcrumb, subtitle, dan aksi | Setiap halaman memakai satu header. Aksi diletakkan di kanan. Halaman detail, create, dan edit mengisi `breadcrumbs` (label => URL) sehingga muncul jejak kecil di atas judul, misalnya `Items / Desk lamp / Edit` (v1.4). |
| Modal konfirmasi | `components/confirm-modal.blade.php` + `public/js/app.js` | primary (Approve), danger (Delete) | Satu modal untuk seluruh aplikasi. Form memakai atribut `data-confirm` (isi), `data-confirm-title`, `data-confirm-button`, dan `data-confirm-variant`. Tanpa JavaScript form langsung terkirim (v1.4). |
| Search form | `components/search-form.blade.php` | — | Mempertahankan filter dan urutan yang sedang aktif. Link `Clear` muncul saat ada kata kunci. |
| Sort link | `components/sort-link.blade.php` | aktif (dengan ▲ atau ▼), tidak aktif | Kolom yang dipakai harus ada di allow-list `resolveSort()` di controller. |
| Form controls | `text-input`, `select`, `textarea`, `checkbox`, `input-label`, `input-error` | wajib (tanda `*` merah), opsional | Label selalu di atas field. Error tampil tepat di bawah field; field yang error diberi border merah (`is-invalid`), `aria-invalid="true"`, dan `aria-describedby` yang menunjuk ke pesan error (`{field}-error`). Tanda `*` disembunyikan dari pembaca layar dan diganti teks "(required)" (v1.5). Ring fokus dan checkbox tercentang berwarna hijau brand (v1.4). Saat form dikirim tombol submit dinonaktifkan dan bertuliskan `Saving…` (v1.4). |
| Navigasi | `nav-group`, `nav-link`, sidebar `offcanvas-lg` | aktif, normal, hover; tetap (desktop) atau geser (mobile/tablet) | Label grup huruf kapital kecil; item aktif berlatar `brand-50`. Tombol ☰ memiliki `aria-label="Open menu"`. |
| Pagination | Bootstrap 5 (`Paginator::useBootstrapFive()`) | halaman aktif, normal, nonaktif | Warna hijau brand; teks "Showing x to y of z results" di kiri. |
| Notifikasi | `components/notifications-dropdown.blade.php` | belum dibaca, sudah dibaca, kosong | Maksimal 10 item; badge merah menunjukkan jumlah belum dibaca (maks. `9+`). Tombol lonceng dibacakan "Notifications, 2 unread" dan tombol ✓ "Mark as read" (v1.5). |
| Grafik | `charts/bar-list`, `charts/dual-bars` | berisi data, kosong | Grafik CSS sederhana tanpa library JavaScript. Bila kosong tampil `No stock movements in the last 30 days.` atau `No items issued yet.` (v1.4). |
| Logo | `brand-logo`, `brand-mark` | lengkap, ikon saja | Logo lengkap di sidebar, topbar mobile, dan halaman login. |

### 6.5 Pemetaan status

| Konsep | Nilai | Warna badge | Teks |
|---|---|---|---|
| Status permintaan | Pending | Warning (kuning, teks gelap) | `Pending` |
| Status permintaan | Approved | Success (hijau) | `Approved` |
| Status permintaan | Rejected | Danger (merah) | `Rejected` |
| Jenis pergerakan stok | In | Success | `In` |
| Jenis pergerakan stok | Out | Danger | `Out` |
| Status barang | Aktif / nonaktif | Success / Secondary | `Active` / `Inactive` |
| Jumlah stok | Di atas minimum / sama atau di bawah minimum | Success / Danger, ditambah latar baris merah muda | Angka stok |

## 7. Spesifikasi Layar

### 7.1 Login

![Login](uiux/screenshots/01-login.png)

*Gambar 4. Halaman login.*

| Elemen | Spesifikasi |
|---|---|
| Layout | Kartu putih lebar maksimum 28rem di tengah layar, logo di atasnya |
| Field | Email (autofocus) dan Password, keduanya wajib |
| Aksi | `Log in` (lebar penuh), checkbox `Remember me`, link `Register` |
| Error | Pesan di bawah field; email lama tetap terisi |
| Setelah login | Diarahkan ke Dashboard (`/admin`) |

### 7.2 Dashboard

![Dashboard admin](uiux/screenshots/03-dashboard-admin.png)

*Gambar 5. Dashboard untuk Admin dan Super Admin.*

| Elemen | Spesifikasi |
|---|---|
| Kartu statistik | `Total items`, `Low stock items` (merah bila lebih dari 0, hijau bila 0), `Pending requests` (kuning tua `#664d03` bila lebih dari 0) |
| Grafik kiri | `Stock In/Out (last 30 days)`: batang hijau (In) dan merah (Out) per hari; tooltip berisi tanggal dan jumlah. Bila tidak ada pergerakan tampil `No stock movements in the last 30 days.` |
| Grafik kanan | `Quantity Issued by Department`: bar horizontal jumlah barang keluar per departemen. Bila kosong tampil `No items issued yet.` |
| Blok konten | Banner dari Content Block `dashboard-banner`, tampil di atas statistik bila diisi |

![Notifikasi](uiux/screenshots/04-dashboard-notifikasi.png)

*Gambar 6. Dropdown notifikasi dengan dua notifikasi belum dibaca.*

| Elemen | Spesifikasi |
|---|---|
| Ikon lonceng | Badge merah berisi jumlah belum dibaca; hilang bila semua sudah dibaca |
| Item belum dibaca | Latar `brand-50`, tombol ✓ untuk menandai dibaca |
| Judul notifikasi | Link ke detail permintaan |
| Aksi header | `Mark all read`, tampil hanya bila ada yang belum dibaca |
| Kosong | Teks `No notifications yet.` |

![Notifikasi keputusan](uiux/screenshots/36-dashboard-notifikasi-keputusan.png)

*Gambar 7. Notifikasi keputusan untuk Employee (v1.3): satu ditolak dengan alasan, satu disetujui.*

| Jenis | Judul | Isi |
|---|---|---|
| Permintaan baru (untuk Admin) | `New item request submitted` | `{nama} submitted request #N` |
| Disetujui (untuk pemohon) | `Your item request was approved` | `Request #N was approved by {nama}.` |
| Ditolak (untuk pemohon) | `Your item request was rejected` | `Request #N was rejected by {nama}: {alasan}` |

Notifikasi keputusan hanya dikirim bila Approve atau Reject berhasil, dan tidak dikirim bila Admin memutuskan permintaannya sendiri.

![Dashboard employee](uiux/screenshots/05-dashboard-employee.png)

*Gambar 8. Dashboard untuk Employee.*

Employee hanya melihat kartu `My pending requests` dan tabel `My Recent Requests` (5 permintaan terakhir miliknya, terbaru di atas; bila waktunya sama, nomor terbesar di atas). Nomor permintaan menjadi link ke detail.

### 7.3 Items — daftar

![Daftar barang](uiux/screenshots/06-items-index.png)

*Gambar 9. Daftar barang dengan penanda stok rendah.*

| Elemen | Spesifikasi |
|---|---|
| Banner peringatan | `N item(s) at or below minimum stock.` tampil bila ada barang dengan stok sama atau di bawah minimum |
| Header | Judul `Items`, pencarian (nama dan SKU), tombol `+ New Item` (hanya bila berhak) |
| Filter | Tombol toggle `Low stock only`; saat aktif tombol berwarna kuning |
| Tabel | Category, Unit, Name, SKU, Quantity, Minimum, Active, aksi `View` dan `Edit` |
| Urutan | Name, Quantity, dan Minimum bisa diurutkan (header berwarna hijau); kolom aktif diberi ▲ atau ▼ |
| Stok rendah | Baris berlatar merah muda (`table-danger`) dan badge jumlah berwarna merah |
| Kosong | `No items found.` di tengah tabel |
| Pagination | 15 baris per halaman, gaya Bootstrap dengan halaman aktif berwarna hijau brand |

![Filter stok rendah](uiux/screenshots/07-items-filter-stok-rendah.png)

*Gambar 10. Filter `Low stock only` aktif.*

### 7.4 Items — form dan validasi

![Form barang](uiux/screenshots/08-items-create.png)

*Gambar 11. Form tambah barang.*

| Field | Tipe | Wajib | Aturan |
|---|---|---|---|
| Category | Select | Ya | Harus kategori yang ada |
| Unit of measure | Select | Ya | Harus satuan yang ada |
| Name | Teks | Ya | — |
| SKU | Teks | Tidak | Unik bila diisi |
| Quantity | Angka | Ya | Minimal 0 |
| Minimum quantity | Angka | Ya | Minimal 0 |
| Description | Textarea | Tidak | — |
| Active | Checkbox | — | Default dicentang |

![Validasi](uiux/screenshots/09-items-validasi-error.png)

*Gambar 12. State error validasi: ringkasan satu kalimat di atas, field yang error berborder merah, dan pesan dengan nama field yang mudah dipahami di bawahnya.*

Pesan memakai nama field yang dipahami pengguna, bukan nama kolom database: `Please select a category.`, `Please select a unit of measure.`, `The minimum quantity field is required.` Hal yang sama berlaku di form stok (`Please select an item.`, `date received`), permintaan, penolakan (`Please give a reason for the rejection.`), user, dan registrasi (`Please select a department.`).

### 7.5 Items — detail

![Detail barang](uiux/screenshots/10-items-detail.png)

*Gambar 13. Detail barang dengan aksi Edit dan Delete.*

Di atas judul ada breadcrumb `Items / {nama barang}`. Delete membuka modal konfirmasi berwarna merah. Bila barang masih dipakai di permintaan atau pergerakan stok, penghapusan ditolak dengan flash error.

![Modal hapus](uiux/screenshots/37-items-modal-hapus.png)

*Gambar 14. Modal konfirmasi Delete (v1.4). Pola yang sama dipakai di kategori, satuan, departemen, dan blok konten.*

### 7.6 Item Requests — daftar

![Daftar permintaan admin](uiux/screenshots/11-requests-index-admin.png)

*Gambar 15. Daftar permintaan untuk Admin, terbuka di tab Pending.*

| Elemen | Spesifikasi |
|---|---|
| Blok konten | `request-page-notice` di atas header, bisa diubah dari menu CMS |
| Tab status | `All`, `Pending`, `Approved`, `Rejected` (nav pills hijau brand) dengan badge jumlah. Default `Pending` untuk user yang berhak menyetujui dan `All` untuk Employee. Disimpan di URL (`?status=`), urutan tetap dipertahankan, halaman kembali ke 1. Nilai tidak dikenal kembali ke default. (v1.3) |
| Tabel | `#`, Requested by, Department, Items (jumlah baris), Status, Requested at, Decided by, `View` |
| Urutan | `#` dan `Requested at` bisa diurutkan |
| Scope | Admin melihat semua; Employee hanya miliknya sendiri, termasuk angka di badge tab |

![Daftar permintaan employee](uiux/screenshots/12-requests-index-employee.png)

*Gambar 16. Daftar permintaan untuk Employee, terbuka di tab All.*

### 7.7 Item Requests — form permintaan

![Form permintaan](uiux/screenshots/13-requests-create.png)

*Gambar 17. Form permintaan barang.*

![Peringatan stok](uiux/screenshots/34-requests-peringatan-stok.png)

*Gambar 18. Peringatan stok: baris pertama meminta lebih dari stok, baris kedua barang yang stoknya habis, baris ketiga normal.*

| Elemen | Spesifikasi |
|---|---|
| Baris barang | Select barang (hanya barang aktif) dan Qty (minimal 1); minimal satu baris. Setiap pilihan menampilkan stok dan satuan, misalnya `Copy paper — 42 box available`. |
| Peringatan stok | Bila Qty melebihi stok muncul teks kuning tua di bawah barang: `Only 32 box in stock. The request may be rejected.` atau `This item is out of stock.` Permintaan tetap bisa dikirim; stok dicek ulang saat disetujui. |
| `+ Add item` | Menambah baris baru di bawah |
| `Remove` | Menghapus baris. Disembunyikan bila hanya ada satu baris dan muncul lagi saat baris ditambah (v1.4) |
| Justification | Opsional, alasan permintaan |
| Validasi | Barang yang sama tidak boleh dipilih dua kali (pesan khusus). Setelah error, semua baris yang sudah diisi dipulihkan beserta barang, Qty, dan peringatan stoknya; pesan error tampil di bawah field pada baris yang bersangkutan (v1.5). |
| Setelah submit | Status Pending; semua user yang memiliki permission `Approve:ItemRequest` menerima notifikasi |

![Form dipulihkan](uiux/screenshots/39-requests-pulih-setelah-error.png)

*Gambar 19. Form permintaan setelah error validasi (v1.5): kedua baris dipulihkan, baris pertama tetap menampilkan peringatan stok, Qty `0` di baris kedua ditandai merah dengan pesannya.*

### 7.8 Item Requests — detail dan keputusan

![Detail pending](uiux/screenshots/14-requests-detail-pending.png)

*Gambar 20. Detail permintaan Pending dengan tombol Approve, Reject, dan kolom `In stock`.*

![Stok kurang](uiux/screenshots/35-requests-stok-kurang.png)

*Gambar 21. Peringatan di detail bila stok lebih sedikit dari jumlah yang diminta.*

![Panel tolak](uiux/screenshots/15-requests-panel-tolak.png)

*Gambar 22. Panel `Reason` setelah tombol Reject diklik.*

![Modal approve](uiux/screenshots/38-requests-modal-approve.png)

*Gambar 23. Modal konfirmasi Approve dengan ringkasan permintaan (v1.4).*

![Detail approved](uiux/screenshots/16-requests-detail-approved.png)

*Gambar 24. Detail permintaan yang sudah Approved: tombol aksi tidak tampil lagi.*

| Elemen | Spesifikasi |
|---|---|
| Aksi | `Approve` dan `Reject` hanya tampil bila status Pending dan user berhak |
| Approve | Modal konfirmasi berisi ringkasan: pemohon, departemen, serta jumlah, satuan, dan nama setiap barang. Stok berkurang dalam satu transaksi; gagal dengan pesan jelas bila stok kurang atau permintaan sudah diputuskan orang lain |
| Reject | Membuka panel berlatar merah muda; `Reason` wajib diisi; `Confirm rejection` langsung mengirim tanpa dialog kedua (v1.4) |
| Data | Requested by, Department, Status, Requested at, Decided by, Decided at, Justification, Decision notes (bila ada) |
| Barang | Tabel Item dan Quantity. Untuk user yang berhak menyetujui dan status Pending ditambah kolom `In stock` (jumlah dan satuan); badge merah bila stok kurang (v1.3) |
| Peringatan stok | Kotak kuning di atas tabel: `1 item has less stock than requested. Approving will fail until stock is added.` Tidak tampil untuk Employee (v1.3) |
| Setelah keputusan | Pemohon menerima notifikasi (Bagian 7.2) |

### 7.9 Stock Movements

![Daftar pergerakan stok](uiux/screenshots/17-stock-index.png)

*Gambar 25. Daftar pergerakan stok dengan filter jenis.*

![Record stock in](uiux/screenshots/18-stock-create.png)

*Gambar 26. Form `Record Stock In`.*

| Elemen | Spesifikasi |
|---|---|
| Judul dan menu | `Stock Movements` (v1.4; sebelumnya `Stock Adjustments`). Tombol dan form tetap `Record Stock In` karena hanya mencatat barang masuk (FR-20). |
| Filter | `All types`, `In`, `Out` |
| Tabel | Item, Type (badge), Quantity, Department, Performed by, Note, Date, `View` |
| Form | Item, Quantity (minimal 1), Date received (default sekarang), Note |
| Aturan | Form ini selalu membuat pergerakan `In`. Pergerakan `Out` hanya dibuat otomatis saat permintaan disetujui; subtitle form menjelaskan hal ini. |

### 7.10 Master data lain dan CMS

![Kategori](uiux/screenshots/19-categories-index.png)

*Gambar 27. Daftar kategori. Departments dan Units of Measure memakai pola yang sama.*

![Content blocks](uiux/screenshots/20-content-blocks-index.png)

*Gambar 28. Daftar blok konten.*

### 7.11 Users dan Roles

![Users](uiux/screenshots/21-users-index.png)

*Gambar 29. Daftar pengguna.*

![Roles](uiux/screenshots/22-roles-index.png)

*Gambar 30. Daftar role.*

![Edit role](uiux/screenshots/23-roles-edit.png)

*Gambar 31. Edit permission role, dikelompokkan per entitas.*

| Elemen | Spesifikasi |
|---|---|
| Users | Admin dapat mengubah role dan departemen user, kecuali akun super_admin. Pilihan role `super_admin` hanya tersedia untuk super_admin. |
| Roles | Hanya super_admin. Permission ditampilkan per entitas dalam grid 3 kolom; label checkbox berisi ability (`View`, `Create`, `Update`, dan seterusnya). |

## 8. State dan Feedback

| State | Tampilan | Contoh |
|---|---|---|
| Kosong | Teks abu-abu di tengah tabel atau grafik | `No items found.`, `No item requests found.`, `No notifications yet.`, `No stock movements in the last 30 days.` |
| Memuat | Tombol submit dinonaktifkan dan bertuliskan `Saving…`; halaman dirender server | Semua form POST, termasuk login (v1.4) |
| Sukses | Flash hijau yang bisa ditutup | Setelah simpan, approve, reject, hapus |
| Peringatan | Flash atau banner kuning | Banner stok rendah di daftar barang |
| Error validasi | Ringkasan merah satu kalimat di atas, border merah dan pesan merah di bawah field; input lama dipertahankan, termasuk baris permintaan | `Please fix 3 fields below.` |
| Error bisnis | Flash merah | Stok tidak cukup; permintaan sudah diputuskan; data masih dipakai |
| Tidak berhak | Halaman 403 | Employee membuka `/admin/items` |
| Tidak ditemukan | Halaman 404 | ID yang tidak ada |
| Destruktif | Modal konfirmasi sebelum dikirim; Reject memakai panel alasan sebagai konfirmasi | Delete, Approve, Reject |

## 9. Microcopy dan Konten

### 9.1 Gaya bahasa

- Bahasa Inggris sederhana dan langsung (NFR-14). Gunakan kata kerja di tombol: `Submit request`, `Record`, `Save`, `Confirm rejection`.
- Pesan error menjelaskan apa yang salah dan apa yang harus dilakukan.
- Hindari istilah teknis seperti nama kolom database (`category id`) di pesan yang dilihat pengguna.

### 9.2 Glosarium label

| Label UI | Arti | Lokasi |
|---|---|---|
| Item | Barang | Master data, permintaan, stok |
| Item Request | Permintaan barang | Menu Inventory Requests |
| Justification | Alasan permintaan dari Employee | Form permintaan |
| Reason / Decision notes | Alasan penolakan dari Admin | Panel Reject, detail permintaan |
| Stock Movements | Daftar pergerakan stok masuk dan keluar | Menu Stock |
| Record Stock In | Mencatat barang masuk | Tombol dan form stok |
| Minimum quantity | Batas stok rendah | Form barang |
| Low stock | Stok sama dengan atau di bawah minimum | Dashboard, daftar barang |

### 9.3 Inkonsistensi yang ditemukan

| Lokasi | Saat ini | Usulan |
|---|---|---|
| Menu Stock | `Stock Adjustments`, sedangkan data disebut Stock Movements dan tombolnya `Record Stock In` | Diseragamkan menjadi `Stock Movements` (v1.4) |
| Pesan validasi | `The category id field is required.` | Menjadi `Please select a category.` (v1.4) |
| Pesan validasi | `The unit of measure id field is required.` | Menjadi `Please select a unit of measure.` (v1.4) |

## 10. Responsif

Sejak versi 1.1 layout menyesuaikan empat kelompok layar. Aturannya ada di bagian "Responsive" pada `public/css/app.css`.

| Kelompok | Lebar | Perilaku |
|---|---|---|
| Mobile | < 576px | Menu lewat tombol ☰ (offcanvas). Judul halaman di baris sendiri; pencarian dan tombol aksi selebar layar. Baris barang di form permintaan bertumpuk. Kartu statistik satu kolom. |
| Tablet | 576–991px | Menu lewat tombol ☰. Header halaman satu baris bila muat. Kartu statistik 3 kolom, form 2 kolom. |
| Mobile dan tablet | < 992px | Sel tabel tidak dipatah; tabel digeser ke samping di dalam kartunya sehingga halaman tidak melebar. |
| Desktop | 992–1919px | Sidebar tetap di kiri; grafik dashboard 2 kolom; konten maksimum 72rem. |
| TV dan layar besar | ≥ 1920px | Ukuran huruf dasar naik (17px, lalu 20px di 2560px dan 28px di 3840px) dan konten maksimum 96rem, agar terbaca dari jarak jauh. Ikon topbar ikut membesar. |

### 10.1 Mobile (390px)

![Items mobile](uiux/screenshots/24-items-index-mobile.png)

*Gambar 32. Daftar barang di layar 390px: tombol ☰ di kiri topbar, pencarian dan `+ New Item` selebar layar, tabel bisa digeser ke samping.*

![Menu mobile](uiux/screenshots/27-menu-mobile.png)

*Gambar 33. Menu navigasi terbuka setelah tombol ☰ diketuk.*

![Request mobile](uiux/screenshots/25-requests-create-mobile.png)

*Gambar 34. Form permintaan: pilihan barang dan Qty selebar layar; `Remove` muncul di baris berikutnya setelah barang kedua ditambah.

![Detail mobile](uiux/screenshots/29-requests-detail-mobile.png)

*Gambar 35. Detail permintaan: tombol `Approve` dan `Reject` berbagi lebar layar.*

![Dashboard mobile](uiux/screenshots/28-dashboard-mobile.png)

*Gambar 36. Dashboard: kartu statistik bertumpuk satu kolom.*

![Login mobile](uiux/screenshots/02-login-mobile.png)

*Gambar 37. Halaman login dengan jarak di sisi kiri dan kanan.*

### 10.2 Tablet (768px)

![Items tablet](uiux/screenshots/30-items-index-tablet.png)

*Gambar 38. Daftar barang di tablet: header satu baris, tabel digeser ke samping, pagination di bawah.*

![Dashboard tablet](uiux/screenshots/31-dashboard-tablet.png)

*Gambar 39. Dashboard di tablet.*

### 10.3 TV (1920px)

![Dashboard TV](uiux/screenshots/32-dashboard-tv.png)

*Gambar 40. Dashboard di layar 1920px: huruf dan elemen lebih besar, konten lebih lebar.*

![Items TV](uiux/screenshots/33-items-index-tv.png)

*Gambar 41. Daftar barang di layar 1920px.*

## 11. Aksesibilitas

### 11.1 Kontras warna (WCAG 2.1 AA)

Batas lulus: 4,5:1 untuk teks normal, 3:1 untuk teks besar (≥ 24px, atau ≥ 18,7px tebal).

| Pasangan warna | Rasio | Hasil |
|---|---|---|
| Teks utama `#212529` di atas putih | 15,43 | Lulus |
| Teks sekunder `#565e64` di atas putih (v1.5; sebelumnya `#6c757d`, 4,69) | 6,60 | Lulus |
| Teks sekunder `#565e64` di atas latar halaman `#f8f9fa` (v1.5; sebelumnya 4,45) | 6,26 | Lulus |
| Teks sekunder di baris stok rendah `#f8d7da` (v1.5; sebelumnya 3,51) | 4,94 | Lulus |
| Label grup menu `#6c757d` di atas putih (v1.2; sebelumnya `#adb5bd`, 2,07) | 4,69 | Lulus |
| Teks putih di tombol primary `#1b7423` (v1.4; sebelumnya `#078c03`, 4,41) | 5,88 | Lulus |
| Teks putih di tombol hover `#285942` | 8,08 | Lulus |
| Link `#1b7423` di atas putih (v1.4; sebelumnya 4,41) | 5,88 | Lulus |
| Link breadcrumb `#1b7423` di atas latar halaman `#f8f9fa` | 5,58 | Lulus |
| Menu aktif `#1b7423` di atas `#f0f7ec` | 5,39 | Lulus |
| Angka pending `#664d03` di atas putih (v1.2; sebelumnya `#ffc107`, 1,63) | 7,99 | Lulus |
| Angka stok rendah `#dc3545` di atas putih | 4,53 | Lulus |
| Badge Pending (teks hitam di atas `#ffc107`) | 12,88 | Lulus |
| Badge Approved, In, Active (putih di atas `#198754`) | 4,53 | Lulus |
| Badge Rejected, Out (putih di atas `#dc3545`) | 4,53 | Lulus |
| Teks logo `#285942` di atas putih | 8,08 | Lulus |

### 11.2 Hal lain

| Aspek | Kondisi saat ini | Catatan |
|---|---|---|
| Label form | Semua field memakai `<label for>` | Baik |
| Bahasa halaman | `lang="en"` | Sesuai NFR-14 |
| Penanda wajib | Tanda `*` merah dengan `aria-hidden`, ditambah teks tersembunyi "(required)" (v1.5) | Baik |
| Error validasi | Teks merah di bawah field, terhubung lewat `aria-describedby`; field diberi `aria-invalid` dan border merah (v1.5) | Baik |
| Fokus keyboard | Ring fokus hijau brand `rgba(27, 116, 35, 0.25)` di field, tombol, link menu, dan pagination (v1.4) | Baik |
| Ikon tanpa teks | Lonceng notifikasi (`Notifications, N unread`) dan tombol ✓ (`Mark as read`) memakai `aria-label`; ikon SVG `aria-hidden` (v1.5) | Baik |
| Grafik | Batang CSS dengan `title` | Sediakan ringkasan teks untuk pembaca layar |
| Status | Warna selalu disertai teks | Baik |

## 12. Evaluasi Heuristik

Skor 1 (buruk) sampai 5 (sangat baik).

| No | Heuristik Nielsen | Skor | Catatan |
|---|---|---|---|
| H1 | Visibilitas status sistem | 5 | Badge status, banner stok rendah, notifikasi (termasuk keputusan untuk pemohon sejak v1.3), dan menu aktif jelas. Tombol submit menampilkan `Saving…` saat form dikirim (v1.4). |
| H2 | Kesesuaian dengan dunia nyata | 5 | Istilah sesuai proses gudang; penamaan stok seragam `Stock Movements` (v1.4). |
| H3 | Kendali dan kebebasan pengguna | 4 | Ada tombol Cancel, flash yang bisa ditutup, modal yang bisa dibatalkan, dan breadcrumb kembali ke daftar (v1.4). Belum ada undo setelah hapus. |
| H4 | Konsistensi dan standar | 5 | Pola index/create/show/edit konsisten. Pagination, checkbox, ring fokus, dan modal memakai warna brand (v1.1, v1.4). |
| H5 | Pencegahan error | 5 | Konfirmasi aksi destruktif, data yang dipakai tidak bisa dihapus, barang duplikat ditolak. Peringatan muncul bila jumlah yang diminta melebihi stok (v1.2). Modal Approve menampilkan ringkasan dan tombol tidak bisa diklik dua kali (v1.4). |
| H6 | Mengenali, bukan mengingat | 5 | Form permintaan menampilkan stok dan satuan (v1.2), dan detail permintaan menampilkan stok saat ini bagi Admin (v1.3). |
| H7 | Fleksibilitas dan efisiensi | 4 | Ada pencarian, urutan, dan tab status permintaan (v1.3). Belum ada aksi massal. |
| H8 | Desain estetis dan minimalis | 5 | Bersih, ruang putih cukup, hierarki visual jelas. |
| H9 | Membantu mengenali dan memulihkan error | 5 | Input lama dipertahankan, termasuk baris permintaan (v1.5). Pesan memakai nama field yang dipahami pengguna, tampil satu kali di bawah field (v1.4), dan field yang error berborder merah (v1.5). |
| H10 | Bantuan dan dokumentasi | 3 | Blok konten bisa dipakai untuk petunjuk. Belum ada teks bantu di field. |

## 13. Temuan dan Rekomendasi

### 13.1 Skala severity

| Severity | Arti |
|---|---|
| Kritis | Merusak tampilan atau menghalangi tugas utama; perbaiki sebelum dipakai luas |
| Tinggi | Menghambat sebagian pengguna; perbaiki di rilis berikutnya |
| Sedang | Menambah waktu atau risiko salah; masukkan ke backlog prioritas |
| Rendah | Kosmetik atau penyempurnaan |

### 13.2 Daftar temuan

| ID | Temuan | Severity | Rekomendasi | Status |
|---|---|---|---|---|
| F-01 | Pagination memakai view bawaan Laravel (Tailwind) sehingga tampil rusak di Bootstrap: link tanpa gaya dan ikon panah raksasa. Terjadi di semua daftar dengan lebih dari 15 data. | Kritis | Panggil `Paginator::useBootstrapFive()` di `AppServiceProvider::boot()`. Sudah diterapkan, dengan warna brand. | Selesai (v1.1) |
| F-02 | Di bawah lebar 992px sidebar hilang tanpa menu pengganti, sehingga pengguna tidak bisa berpindah halaman. | Tinggi | Tambahkan tombol menu di topbar yang membuka sidebar sebagai Bootstrap offcanvas. Sudah diterapkan dengan `offcanvas-lg` (Bagian 10). | Selesai (v1.1) |
| F-03 | Di layar kecil, header halaman dan tabel melebar melewati layar; tombol aksi terpotong. | Sedang | Buat header bertumpuk (`flex-wrap`), pastikan tabel memakai scroll horizontal di dalam kartu. | Selesai (v1.1) |
| F-04 | Employee tidak melihat stok tersedia saat memilih barang, sehingga baru tahu stok kurang setelah ditolak. | Sedang | Tampilkan stok dan satuan di opsi (`Pulpen — 42 pcs`) atau di samping field Qty; beri peringatan bila Qty melebihi stok. Sudah diterapkan dengan stok di setiap opsi dan peringatan per baris. | Selesai (v1.2) |
| F-05 | Angka `Pending requests` berwarna kuning `#ffc107` di atas putih (kontras 1,63). | Sedang | Gunakan `text-warning-emphasis` (`#664d03`) atau badge kuning dengan teks gelap. | Selesai (v1.2) |
| F-06 | Label grup menu `#adb5bd` kontrasnya 2,07. | Sedang | Gunakan `#6c757d`. | Selesai (v1.2) |
| F-07 | Teks putih di tombol primary dan link hijau kontrasnya 4,41, sedikit di bawah 4,5. | Rendah | Jadikan `--brand-700` (`#1b7423`) warna dasar tombol dan link, atau tebalkan teks tombol. Sudah diterapkan: `--bs-primary`, tombol, link, dan pagination memakai `#1b7423` (kontras 5,88). | Selesai (v1.4) |
| F-08 | Approve, Reject, dan Delete memakai dialog `confirm()` bawaan browser. Reject meminta konfirmasi dua kali (panel dan dialog). | Rendah | Ganti dengan modal Bootstrap yang menampilkan ringkasan permintaan. Untuk Reject, panel alasan sudah cukup sebagai konfirmasi. Sudah diterapkan dengan satu modal bersama; Approve menampilkan ringkasan barang, Reject cukup dengan panel alasan. | Selesai (v1.4) |
| F-09 | Pesan validasi memakai nama kolom teknis (`category id`, `unit of measure id`). | Rendah | Definisikan `attributes()` atau `messages()` di Form Request. Sudah diterapkan di semua Form Request dan registrasi. | Selesai (v1.4) |
| F-10 | Error validasi tampil dua kali: ringkasan di atas dan di bawah setiap field. | Rendah | Pertahankan pesan per field; ringkasan cukup satu kalimat, misalnya "Please fix 5 fields below.". Sudah diterapkan; pesan baris permintaan dan permission tampil di dekat field-nya. | Selesai (v1.4) |
| F-11 | Checkbox tercentang dan ring fokus berwarna biru Bootstrap, bukan hijau brand. | Rendah | Setel `--bs-focus-ring-color` dan warna `.form-check-input:checked` di `app.css`. Sudah diterapkan. | Selesai (v1.4) |
| F-12 | Grafik `Stock In/Out` tidak menampilkan pesan apa pun bila tidak ada data 30 hari terakhir; area grafik kosong. | Rendah | Tampilkan `No stock movements in the last 30 days.` Sudah diterapkan, juga untuk grafik per departemen (`No items issued yet.`). | Selesai (v1.4) |
| F-13 | Penamaan stok tidak seragam: menu `Stock Adjustments`, data Stock Movements, tombol `Record Stock In`. | Rendah | Seragamkan menjadi `Stock Movements`. Sudah diterapkan di menu dan judul halaman; `Record Stock In` tetap sebagai nama aksi. | Selesai (v1.4) |
| F-14 | Tombol `Remove` pada satu-satunya baris permintaan tidak melakukan apa pun dan tanpa penjelasan. | Rendah | Sembunyikan atau nonaktifkan `Remove` bila hanya ada satu baris. Sudah diterapkan: tombol disembunyikan dan muncul lagi saat baris ditambah. | Selesai (v1.4) |
| F-15 | Daftar permintaan belum bisa difilter per status, dan detail permintaan tidak menampilkan stok saat ini. Admin harus mencari permintaan Pending dan mengecek stok di halaman lain. | Sedang | Tambahkan tab filter `Pending / Approved / Rejected / All` (default Pending) dan kolom stok tersedia di tabel barang pada detail permintaan. Sudah diterapkan, ditambah peringatan bila stok kurang. | Selesai (v1.3) |
| F-16 | Tombol submit tidak berubah saat form dikirim, sehingga pengguna bisa mengklik dua kali. | Rendah | Nonaktifkan tombol dan ubah teksnya (`Saving…`) saat submit. Sudah diterapkan untuk semua form POST, termasuk login dan registrasi. | Selesai (v1.4) |
| F-17 | Halaman detail tidak punya breadcrumb atau link kembali ke daftar. | Rendah | Tambahkan breadcrumb kecil di atas judul (`Items / eligendi fugit ullam`). Sudah diterapkan di semua halaman detail, create, dan edit. | Selesai (v1.4) |
| F-18 | `My Recent Requests` diurutkan hanya berdasarkan `requested_at`, sehingga permintaan dengan waktu sama bisa tampil acak. | Rendah | Tambahkan urutan kedua berdasarkan `id` menurun. Sudah diterapkan. | Selesai (v1.4) |
| F-19 | Employee tidak mendapat notifikasi saat permintaannya disetujui atau ditolak; status hanya diketahui dengan membuka aplikasi. | Sedang | Kirim notifikasi ke pemohon saat status berubah, berisi status dan alasan penolakan. Sudah diterapkan sebagai notifikasi database di lonceng. | Selesai (v1.3) |
| F-20 | Pesan error validasi tidak terhubung dengan field-nya, sehingga pembaca layar tidak membacakannya saat field difokuskan. | Sedang | Tambahkan `aria-invalid` dan `aria-describedby` di field yang error. Sudah diterapkan di komponen `text-input`, `select`, dan `textarea`, ditambah border merah. | Selesai (v1.5) |
| F-21 | Tombol lonceng dan ✓ hanya berupa ikon tanpa nama; penanda wajib hanya tanda `*`. | Rendah | Beri `aria-label` dan teks tersembunyi "(required)". Sudah diterapkan. | Selesai (v1.5) |
| F-22 | Teks sekunder `#6c757d` kontrasnya 4,45 di latar halaman dan 3,51 di baris stok rendah. | Sedang | Gelapkan teks sekunder. Sudah diterapkan dengan `#565e64` (6,26 dan 4,94). | Selesai (v1.5) |
| F-23 | Setelah error validasi, form permintaan kembali ke satu baris kosong; barang yang sudah dipilih hilang. | Sedang | Pulihkan semua baris dari input lama dan tampilkan error per baris. Sudah diterapkan. | Selesai (v1.5) |

### 13.3 Prioritas perbaikan

| Tahap | Temuan | Alasan |
|---|---|---|
| Selesai di v1.1 | F-01, F-02, F-03 | Pagination diperbaiki; layout responsif untuk mobile, tablet, dan TV |
| Selesai di v1.2 | F-04, F-05, F-06 | Stok terlihat di form permintaan; kontras warna angka pending dan label menu lulus WCAG AA |
| Selesai di v1.3 | F-15, F-19 | Admin langsung melihat antrean Pending dan stok; pemohon mendapat kabar keputusan |
| Selesai di v1.4 | F-07 sampai F-14, F-16 sampai F-18 | Kontras dan warna brand lulus WCAG AA; konfirmasi, pesan error, dan navigasi lebih jelas |
| Selesai di v1.5 | F-20 sampai F-23 | Error terbaca pembaca layar, ikon bernama, semua teks lulus kontras 4,5:1, dan isi form permintaan tidak hilang setelah error |
| Langkah berikutnya | — | Semua temuan F-01 sampai F-23 sudah selesai. Jalankan uji kegunaan (Bagian 14) dengan pengguna nyata untuk menemukan masalah yang tidak terlihat dari evaluasi heuristik. |

## 14. Rencana Uji Kegunaan

### 14.1 Tujuan

Memastikan Employee dapat mengajukan permintaan tanpa bantuan, dan Admin dapat memproses permintaan serta mencatat barang masuk dengan cepat dan tanpa salah.

### 14.2 Peserta dan metode

- 5 peserta: 3 Employee dari departemen berbeda, 2 Admin gudang.
- Uji moderated, 30 menit per peserta, di laptop kantor (1366×768) memakai data demo.
- Metode think-aloud; layar dan suara direkam dengan izin peserta.

### 14.3 Skenario tugas

| ID | Tugas | Peserta | Kriteria berhasil |
|---|---|---|---|
| T1 | Login dan temukan jumlah permintaan yang masih pending | Semua | Menyebut angka yang benar dalam 30 detik |
| T2 | Ajukan permintaan 2 jenis barang dengan alasan | Employee | Permintaan tersimpan dengan status Pending, tanpa bantuan |
| T3 | Cari tahu apakah permintaan kemarin sudah disetujui | Employee | Membuka detail permintaan yang benar |
| T4 | Setujui permintaan Pending yang paling lama | Admin | Status menjadi Approved dan stok berkurang |
| T5 | Tolak permintaan dengan alasan "stok sedang kosong" | Admin | Status Rejected dan alasan tersimpan |
| T6 | Catat barang masuk 50 unit untuk barang yang stoknya rendah | Admin | Pergerakan In tercatat untuk barang yang benar |
| T7 | Temukan semua barang dengan stok rendah | Admin | Memakai filter `Low stock only` atau kartu dashboard |

### 14.4 Metrik dan target

| Metrik | Target |
|---|---|
| Tingkat keberhasilan tugas | ≥ 90% |
| Waktu T2 (ajukan permintaan) | ≤ 90 detik |
| Waktu T4 (setujui permintaan) | ≤ 45 detik |
| Error kritis (salah barang, salah keputusan) | 0 |
| Skor SUS (System Usability Scale) | ≥ 70 |

## 15. Panduan Handoff ke Developer

| Topik | Panduan |
|---|---|
| Lokasi file | Layout di `resources/views/components/layouts/`, komponen di `resources/views/components/`, view per entitas di `resources/views/{entitas}/`, CSS di `public/css/app.css`, JavaScript di `public/js/app.js` |
| Build | Tidak ada build step, Vite, atau npm. Bootstrap 5.3 dan font dimuat dari CDN. |
| Warna | Pakai token `--brand-*` dan kelas Bootstrap. Jangan menulis kode warna langsung di view. |
| Komponen | Pakai ulang komponen yang ada (Bagian 6.4) sebelum membuat yang baru. |
| Layar baru | Ikuti pola `index`, `create`, `edit`, `show`, dan `_form`; satu `x-page-header` per halaman; konten di dalam kartu `border rounded-3 bg-white`. |
| Urutan kolom | Setiap `<x-sort-link field="...">` baru harus ditambahkan ke allow-list `resolveSort()` di controller. |
| Hak akses | Bungkus menu dan tombol aksi dengan `@can`; server tetap memeriksa lewat policy. |
| Pengujian | Tambahkan halaman baru ke `tests/Feature/PanelSmokeTest.php` agar setiap halaman dipastikan terbuka. |

Checklist sebelum layar dianggap selesai:

1. Semua state ada: kosong, berisi, error validasi, sukses, dan tidak berhak.
2. Label, tombol, dan pesan mengikuti glosarium (Bagian 9.2).
3. Warna status mengikuti pemetaan di Bagian 6.5.
4. Kontras teks lulus WCAG AA (Bagian 11.1).
5. Dapat dipakai dengan keyboard saja (Tab, Enter, Esc).
6. Tampil baik di 390px (mobile), 768px (tablet), 1366×768 (laptop), dan 1920px (TV).

## 16. Lampiran: Daftar Aset Gambar

Screenshot asli tersimpan di `docs/uiux/screenshots/` (desktop 1440px, mobile 390px dengan kepadatan 2x, tablet 768px, TV 1920px). Semua diambil ulang dari versi 1.5. Gambar design system tersimpan di `docs/uiux/design-system/`.

| File | Isi |
|---|---|
| `01-login.png`, `02-login-mobile.png` | Halaman login desktop dan mobile |
| `03-dashboard-admin.png`, `04-dashboard-notifikasi.png`, `05-dashboard-employee.png`, `36-dashboard-notifikasi-keputusan.png` | Dashboard per role, dropdown notifikasi, dan notifikasi keputusan |
| `06-items-index.png` sampai `10-items-detail.png`, `37-items-modal-hapus.png` | Daftar, filter, form, validasi, detail barang, dan modal Delete |
| `11-requests-index-admin.png` sampai `16-requests-detail-approved.png`, `34-requests-peringatan-stok.png`, `35-requests-stok-kurang.png`, `38-requests-modal-approve.png`, `39-requests-pulih-setelah-error.png` | Daftar dengan tab status, form, peringatan stok, form yang dipulihkan setelah error, detail permintaan, dan modal Approve |
| `17-stock-index.png`, `18-stock-create.png` | Pergerakan stok |
| `19-categories-index.png`, `20-content-blocks-index.png` | Master data dan CMS |
| `21-users-index.png` sampai `23-roles-edit.png` | Pengguna dan role |
| `24-items-index-mobile.png`, `25-requests-create-mobile.png`, `27-menu-mobile.png` sampai `29-requests-detail-mobile.png` | Tampilan mobile |
| `30-items-index-tablet.png`, `31-dashboard-tablet.png` | Tampilan tablet |
| `32-dashboard-tv.png`, `33-items-index-tv.png` | Tampilan TV |
| `palette.png`, `typography.png`, `components.png` | Design system |
