# User Requirement Specification (URS) — Aplikasi Inventaris (Inventory)

## Informasi Dokumen

| Item | Keterangan |
| --- | --- |
| Nomor dokumen | URS-INV-001 |
| Nama proyek | Inventory — Aplikasi Inventaris Barang |
| Versi | 1.0 (Draft untuk persetujuan) |
| Tanggal | 7 Desember 2026 |
| Pihak peminta | (nama departemen / unit peminta) |
| Pihak pengembang | Tim IT — Web Developer |
| Dokumen terkait | `docs/design.md` (Dokumen Desain) |
| Status | Menunggu persetujuan |

### Riwayat revisi

| Versi | Tanggal | Perubahan | Disusun oleh |
| --- | --- | --- | --- |
| 1.0 | 7 Desember 2026 | Dokumen awal | (nama penyusun) |

## 1. Pendahuluan

### 1.1 Tujuan dokumen

Dokumen ini berisi kebutuhan pengguna untuk aplikasi Inventory. Setelah ditandatangani, dokumen ini menjadi **kesepakatan ruang lingkup** antara pihak peminta dan pihak pengembang, sekaligus acuan pengujian penerimaan (UAT). Kebutuhan di luar dokumen ini diproses melalui prosedur perubahan (Bagian 8).

### 1.2 Latar belakang

- Stok barang dicatat manual (buku atau spreadsheet), sehingga jumlah stok sering tidak sesuai dengan barang di gudang.
- Permintaan barang dari karyawan disampaikan lisan atau lewat pesan, tanpa catatan siapa meminta, siapa menyetujui, dan kapan.
- Barang yang hampir habis baru diketahui saat diminta, sehingga pembelian ulang terlambat.
- Pemakaian barang per departemen sulit direkap karena data tersebar.

### 1.3 Tujuan sistem

1. Menyediakan satu tempat untuk mencatat data barang beserta stoknya.
2. Menyediakan alur permintaan barang dari karyawan sampai disetujui atau ditolak, dengan riwayat yang jelas.
3. Mengurangi stok secara otomatis saat permintaan disetujui, dan mencatat setiap barang masuk dan keluar.
4. Memberi peringatan barang dengan stok rendah.
5. Menampilkan ringkasan pemakaian barang per departemen dan pergerakan stok harian.

### 1.4 Definisi dan singkatan

| Istilah | Arti |
| --- | --- |
| URS | User Requirement Specification, dokumen kebutuhan pengguna |
| FR | Functional Requirement, kebutuhan fungsional (apa yang harus dilakukan sistem) |
| NFR | Non-Functional Requirement, kebutuhan kualitas sistem (performa, keamanan, dll) |
| UAT | User Acceptance Test, pengujian oleh pihak peminta sebelum sistem diterima |
| SKU | Stock Keeping Unit, kode unik untuk setiap barang |
| Master data | Data acuan: barang, kategori, satuan, dan departemen |
| Permintaan barang | Pengajuan karyawan untuk mengambil satu atau beberapa barang dari stok |
| Baris permintaan | Satu barang beserta jumlahnya di dalam sebuah permintaan |
| Pergerakan stok | Catatan barang masuk (In) atau keluar (Out) |
| Stok minimum | Batas jumlah stok; jika stok sama dengan atau di bawahnya, barang ditandai stok rendah |
| Approver | User yang berhak menyetujui atau menolak permintaan barang (Admin dan Super Admin) |

## 2. Ruang Lingkup

Versi 1.0 mencakup pengelolaan master data, permintaan dan persetujuan barang, pencatatan pergerakan stok, peringatan stok rendah, dashboard, dan pengaturan user serta hak akses.

### 2.1 Termasuk dalam lingkup (In Scope)

| No | Modul | Cakupan |
| --- | --- | --- |
| 1 | Autentikasi | Login, logout, registrasi mandiri karyawan |
| 2 | User & Hak Akses | Atur role dan departemen user; atur permission per role (Super Admin, Admin, Employee) |
| 3 | Master Data | Kelola barang, kategori, satuan, dan departemen |
| 4 | Permintaan Barang | Ajukan permintaan berisi beberapa barang, lihat status, setujui atau tolak dengan catatan |
| 5 | Pergerakan Stok | Catat barang masuk; barang keluar tercatat otomatis dari persetujuan; riwayat dan filter |
| 6 | Stok Rendah | Penanda dan filter barang dengan stok ≤ stok minimum |
| 7 | Dashboard | Ringkasan jumlah barang, stok rendah, permintaan menunggu, grafik pergerakan stok, pemakaian per departemen |
| 8 | Notifikasi | Notifikasi di aplikasi untuk approver saat ada permintaan baru |
| 9 | Konten | Kelola blok teks (pengumuman) yang tampil di dashboard dan halaman permintaan |

### 2.2 Tidak termasuk dalam lingkup (Out of Scope)

- Reset password lewat email dan penguncian login setelah beberapa kali gagal.
- Notifikasi lewat email, WhatsApp, atau kanal lain di luar aplikasi.
- Log aktivitas (audit trail) per user.
- Pembelian barang: data supplier, purchase order, dan penerimaan dari supplier.
- Stock opname (penghitungan fisik dan penyesuaian stok).
- Lebih dari satu gudang atau lokasi penyimpanan.
- Retur barang dan peminjaman barang (barang yang dikembalikan).
- Barcode atau QR code.
- Laporan yang bisa diunduh (Excel atau PDF).
- Aplikasi mobile native.
- Integrasi dengan sistem lain (ERP, akuntansi).

### 2.3 Deliverable (hasil yang diserahkan)

| No | Deliverable | Keterangan |
| --- | --- | --- |
| 1 | Aplikasi web Inventory v1.0 | Ter-deploy di server produksi dan dapat diakses user |
| 2 | Source code | Di repository Git milik perusahaan |
| 3 | Dokumen Desain | Flowchart, use case, activity, sequence, state, DFD, ERD, class, component |
| 4 | Skrip database | Migration dan seeder awal (role, permission, departemen, blok konten) |
| 5 | Panduan pengguna | Untuk Employee dan Admin |
| 6 | Panduan admin & deployment | Instalasi, konfigurasi, backup |
| 7 | Laporan UAT | Hasil pengujian yang ditandatangani |
| 8 | Sesi pelatihan | Satu sesi untuk pengguna kunci |

### 2.4 Scope pekerjaan per tahap

| Tahap | Pekerjaan | Output | Penanggung jawab |
| --- | --- | --- | --- |
| 1. Analisis kebutuhan | Wawancara user, penyusunan URS, review dan persetujuan | URS bertanda tangan | Pengembang + Peminta |
| 2. Desain sistem | Desain database, alur proses, hak akses, mockup UI | Dokumen Desain, mockup | Pengembang |
| 3. Setup proyek | Instalasi Laravel, repository, server staging | Lingkungan development dan staging | Pengembang |
| 4. Pengembangan modul inti | Autentikasi, hak akses, master data, permintaan barang, pergerakan stok | Modul 1–5 berjalan di staging | Pengembang |
| 5. Pengembangan modul pendukung | Stok rendah, dashboard, notifikasi, konten | Modul 6–9 berjalan di staging | Pengembang |
| 6. Pengujian internal | Automated test, uji fungsional, perbaikan bug | Laporan uji internal | Pengembang |
| 7. UAT | Pengujian oleh pihak peminta sesuai skenario Bagian 7 | Laporan UAT bertanda tangan | Peminta + Pengembang |
| 8. Deployment | Deploy ke produksi, input data awal, backup, SSL | Aplikasi live | Pengembang |
| 9. Pelatihan & serah terima | Pelatihan user, penyerahan dokumen | Berita acara serah terima | Pengembang + Peminta |
| 10. Masa garansi | Perbaikan bug yang ditemukan setelah live (30 hari kalender) | Laporan perbaikan | Pengembang |

Jadwal tiap tahap disepakati terpisah setelah dokumen ini ditandatangani.

## 3. Pengguna dan Hak Akses

Sistem memiliki tiga peran. Hak akses Admin dan Employee diatur lewat permission per role, sehingga bisa diubah oleh Super Admin tanpa mengubah kode. Tabel di bawah adalah pengaturan awal.

| Fungsi | Super Admin | Admin (Inventory Manager) | Employee |
| --- | --- | --- | --- |
| Login, logout, melihat dashboard | Ya | Ya | Ya |
| Mengajukan permintaan barang | Ya | Ya | Ya |
| Melihat permintaan barang | Semua | Semua | Milik sendiri saja |
| Menyetujui atau menolak permintaan | Ya | Ya | Tidak |
| Menerima notifikasi permintaan baru | Ya | Ya | Tidak |
| Mengelola barang, kategori, satuan, departemen | Ya | Ya | Tidak |
| Mencatat barang masuk dan melihat riwayat stok | Ya | Ya | Tidak |
| Mengelola blok konten | Ya | Ya | Tidak |
| Mengatur role dan departemen user | Ya | Ya, kecuali terhadap Super Admin | Tidak |
| Memberi role Super Admin | Ya | Tidak | Tidak |
| Mengatur permission per role | Ya | Tidak | Tidak |

## 4. Kebutuhan Fungsional

Prioritas: **Wajib** = harus ada di v1.0 agar sistem diterima; **Penting** = dikerjakan di v1.0, tetapi bisa ditunda dengan kesepakatan kedua pihak.

| ID | Modul | Kebutuhan | Prioritas |
| --- | --- | --- | --- |
| FR-01 | Autentikasi | Sistem harus menyediakan login dengan email dan password, dengan opsi "ingat saya". | Wajib |
| FR-02 | Autentikasi | Karyawan harus dapat mendaftar sendiri dengan nama, email, departemen, dan password; akun baru otomatis berperan Employee. | Penting |
| FR-03 | Autentikasi | User harus dapat logout, dan sesi dihapus saat logout. | Wajib |
| FR-04 | User | Admin harus dapat melihat dan mencari daftar user, lalu mengubah role dan departemen user. | Wajib |
| FR-05 | User | Hanya Super Admin yang dapat memberi role Super Admin atau mengubah user yang berperan Super Admin. | Wajib |
| FR-06 | Hak Akses | Super Admin harus dapat mengatur permission setiap role. | Wajib |
| FR-07 | Master Data | Admin harus dapat menambah, mengubah, melihat, dan menghapus kategori (nama dan kode unik). | Wajib |
| FR-08 | Master Data | Admin harus dapat menambah, mengubah, melihat, dan menghapus satuan (nama dan simbol unik). | Wajib |
| FR-09 | Master Data | Admin harus dapat menambah, mengubah, melihat, dan menghapus departemen (nama dan kode unik). | Wajib |
| FR-10 | Master Data | Admin harus dapat menambah, mengubah, melihat, dan menghapus barang dengan data: kategori, satuan, nama, SKU unik, stok, stok minimum, deskripsi, dan status aktif. | Wajib |
| FR-11 | Master Data | Sistem harus menolak penghapusan data yang masih dipakai (kategori atau satuan yang masih punya barang, departemen yang punya permintaan, barang yang punya riwayat stok atau permintaan) dan menampilkan alasannya. | Wajib |
| FR-12 | Master Data | Daftar data harus dapat dicari, diurutkan per kolom, dan dibagi per halaman. | Penting |
| FR-13 | Permintaan | User harus dapat mengajukan permintaan berisi satu atau beberapa barang aktif beserta jumlahnya dan catatan opsional; satu barang hanya boleh muncul sekali per permintaan. | Wajib |
| FR-14 | Permintaan | Permintaan baru berstatus Pending dan tercatat dengan pemohon, departemen pemohon, dan waktu pengajuan. | Wajib |
| FR-15 | Permintaan | Employee hanya dapat melihat permintaan miliknya sendiri. | Wajib |
| FR-16 | Persetujuan | Approver harus dapat menyetujui permintaan Pending. Saat disetujui, stok setiap barang berkurang sesuai jumlah yang diminta dan tercatat sebagai pergerakan stok Out. | Wajib |
| FR-17 | Persetujuan | Sistem harus menolak persetujuan jika stok salah satu barang tidak cukup; dalam hal ini tidak ada stok yang berubah. | Wajib |
| FR-18 | Persetujuan | Approver harus dapat menolak permintaan Pending dengan catatan alasan yang wajib diisi. | Wajib |
| FR-19 | Persetujuan | Permintaan yang sudah disetujui atau ditolak tidak dapat diputuskan lagi, termasuk jika dua approver memproses bersamaan. | Wajib |
| FR-20 | Pergerakan Stok | Admin harus dapat mencatat barang masuk (barang, jumlah, tanggal, catatan); stok barang bertambah otomatis. | Wajib |
| FR-21 | Pergerakan Stok | Admin harus dapat melihat riwayat pergerakan stok dan memfilternya berdasarkan jenis (In/Out). | Wajib |
| FR-22 | Stok Rendah | Sistem harus menandai barang dengan stok ≤ stok minimum, menampilkan jumlahnya, dan menyediakan filter barang stok rendah. | Wajib |
| FR-23 | Dashboard | Dashboard harus menampilkan jumlah permintaan Pending; untuk Admin juga jumlah barang, jumlah barang stok rendah, grafik barang masuk dan keluar 30 hari terakhir, dan total barang keluar per departemen. | Penting |
| FR-24 | Dashboard | Dashboard Employee harus menampilkan 5 permintaan terakhir miliknya. | Penting |
| FR-25 | Notifikasi | Sistem harus mengirim notifikasi di aplikasi ke semua approver saat ada permintaan baru, dengan tautan ke permintaan tersebut. | Penting |
| FR-26 | Notifikasi | User harus dapat menandai satu atau semua notifikasi sudah dibaca. | Penting |
| FR-27 | Konten | Admin harus dapat mengelola blok konten (judul, isi, tampil/sembunyi) yang ditampilkan di dashboard dan halaman permintaan. | Penting |

## 5. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan |
| --- | --- | --- |
| NFR-01 | Performa | Halaman daftar dan dashboard terbuka dalam waktu maksimal 3 detik pada koneksi kantor normal. |
| NFR-02 | Kapasitas | Sistem mendukung minimal 100 user terdaftar, 20 user aktif bersamaan, dan 5.000 barang. |
| NFR-03 | Keamanan | Seluruh akses melalui HTTPS (SSL). |
| NFR-04 | Keamanan | Password disimpan dalam bentuk hash (bcrypt); tidak pernah disimpan atau dikirim dalam teks biasa. |
| NFR-05 | Keamanan | Setiap aksi dicek hak aksesnya di sisi server, tidak hanya di tampilan. |
| NFR-06 | Keamanan | Sesi login berakhir otomatis setelah 120 menit tidak aktif. |
| NFR-07 | Keamanan | Sistem terlindungi dari serangan umum: SQL injection, XSS, dan CSRF. |
| NFR-08 | Integritas data | Perubahan stok dan pencatatan pergerakan stok terjadi dalam satu transaksi: berhasil semua atau tidak sama sekali. |
| NFR-09 | Integritas data | Stok barang tidak boleh bernilai negatif. |
| NFR-10 | Integritas data | Data yang masih dirujuk data lain tidak dapat dihapus (dijaga oleh aplikasi dan foreign key database). |
| NFR-11 | Ketersediaan | Sistem dapat diakses 24/7, kecuali saat pemeliharaan terjadwal yang diinformasikan sebelumnya. |
| NFR-12 | Backup | Database di-backup otomatis setiap hari, disimpan minimal 7 hari terakhir. |
| NFR-13 | Kompatibilitas | Berjalan di Google Chrome, Microsoft Edge, dan Mozilla Firefox versi terbaru, pada layar desktop/laptop minimal 1366×768. |
| NFR-14 | Kegunaan | Antarmuka berbahasa Inggris. |
| NFR-15 | Pemeliharaan | Kode mengikuti struktur standar Laravel, disimpan di repository Git, dan dilengkapi automated test untuk alur utama. |

## 6. Asumsi, Batasan, dan Dependensi

### 6.1 Asumsi

- Pihak peminta menyediakan narasumber untuk wawancara kebutuhan dan pelaksana UAT sesuai jadwal.
- Pengguna mengakses aplikasi dari komputer atau laptop.
- Seluruh barang disimpan di satu gudang.
- Setiap karyawan yang mengajukan permintaan terdaftar di satu departemen.
- Data awal (daftar barang, stok awal, kategori, satuan, departemen, dan user Admin) diberikan oleh pihak peminta sebelum go-live.

### 6.2 Batasan

- Teknologi: Laravel 13 (PHP 8.3+), tampilan Blade dengan Bootstrap 5, database MySQL.
- Notifikasi hanya di dalam aplikasi; email tidak digunakan di v1.0.
- Barang keluar hanya tercatat melalui persetujuan permintaan, tidak bisa dicatat manual.

### 6.3 Dependensi

- Server atau hosting dengan PHP 8.3+ dan MySQL, domain/subdomain, dan sertifikat SSL tersedia sebelum tahap deployment.
- Repository Git perusahaan tersedia untuk menyimpan source code.

## 7. Kriteria Penerimaan dan UAT

### 7.1 Syarat sistem diterima

1. Semua kebutuhan berprioritas **Wajib** (Bagian 4) lulus UAT.
2. Tidak ada bug kategori **Kritis** atau **Tinggi** yang masih terbuka.
3. Bug kategori **Sedang** dan **Rendah** yang tersisa dicatat dan disepakati jadwal perbaikannya di masa garansi.
4. Seluruh deliverable (Bagian 2.3) sudah diserahkan.
5. Laporan UAT ditandatangani pihak peminta dan pihak pengembang.

### 7.2 Kategori bug

| Kategori | Arti | Contoh |
| --- | --- | --- |
| Kritis | Sistem tidak bisa dipakai atau data salah/hilang | Tidak bisa login, stok berkurang dua kali |
| Tinggi | Fungsi utama tidak berjalan, tidak ada cara lain | Permintaan tidak bisa disetujui |
| Sedang | Fungsi berjalan tetapi tidak sesuai, ada cara lain | Filter stok rendah tidak jalan, tetapi penanda di daftar benar |
| Rendah | Tampilan atau kenyamanan | Salah ketik label, warna tidak konsisten |

### 7.3 Skenario UAT utama

| No | Skenario | FR terkait | Hasil yang diharapkan | Lulus / Gagal |
| --- | --- | --- | --- | --- |
| UAT-01 | Login dengan akun valid dan tidak valid, lalu logout | FR-01, FR-03 | Akun valid masuk dashboard; akun tidak valid ditolak dengan pesan | |
| UAT-02 | Karyawan mendaftar sendiri | FR-02 | Akun baru masuk sebagai Employee di departemen yang dipilih | |
| UAT-03 | Admin mengubah role dan departemen user | FR-04 | Hak akses user berubah sesuai role baru | |
| UAT-04 | Admin mencoba memberi role Super Admin | FR-05 | Ditolak | |
| UAT-05 | Admin membuat kategori, satuan, departemen, dan barang | FR-07 s.d. FR-10 | Data tersimpan; SKU ganda ditolak | |
| UAT-06 | Admin menghapus kategori yang masih punya barang | FR-11 | Ditolak dengan pesan alasan; data tetap ada | |
| UAT-07 | Employee mengajukan permintaan 3 barang | FR-13, FR-14, FR-25 | Status Pending; approver menerima notifikasi | |
| UAT-08 | Employee mengajukan permintaan dengan barang yang sama dua kali | FR-13 | Ditolak dengan pesan | |
| UAT-09 | Employee membuka permintaan milik karyawan lain | FR-15, NFR-05 | Tidak dapat dilihat | |
| UAT-10 | Admin menyetujui permintaan dengan stok cukup | FR-16 | Status Approved; stok berkurang; tercatat pergerakan Out | |
| UAT-11 | Admin menyetujui permintaan dengan stok tidak cukup | FR-17 | Ditolak dengan pesan; stok tidak berubah | |
| UAT-12 | Admin menolak permintaan tanpa catatan, lalu dengan catatan | FR-18 | Tanpa catatan ditolak; dengan catatan status Rejected | |
| UAT-13 | Admin menyetujui permintaan yang sudah diputuskan | FR-19 | Ditolak dengan pesan; stok tidak berubah | |
| UAT-14 | Admin mencatat barang masuk | FR-20, FR-21 | Stok bertambah; tercatat pergerakan In | |
| UAT-15 | Stok barang turun sampai stok minimum | FR-22, FR-23 | Barang ditandai stok rendah dan terhitung di dashboard | |
| UAT-16 | Admin mengisi blok konten dashboard | FR-27 | Teks tampil di dashboard; tersembunyi jika dinonaktifkan | |

Skenario rinci (langkah demi langkah dan data uji) disusun di dokumen UAT terpisah sebelum tahap 7 dimulai.

## 8. Prosedur Perubahan Kebutuhan (Change Request)

Setelah dokumen ini ditandatangani, setiap penambahan atau perubahan kebutuhan diproses sebagai change request (CR).

1. Pihak peminta mengajukan CR secara tertulis (email atau formulir CR) berisi: apa yang diubah, alasan, dan tingkat urgensi.
2. Pihak pengembang menganalisis dampak CR terhadap waktu, tenaga, dan fitur lain, paling lambat 3 hari kerja.
3. Kedua pihak memutuskan: **diterima**, **ditunda ke versi berikutnya**, atau **ditolak**.
4. CR yang diterima dicatat di riwayat revisi dokumen ini (versi naik, misalnya 1.0 menjadi 1.1) dan ditandatangani ulang oleh kedua pihak.
5. Pekerjaan CR baru dimulai setelah persetujuan tertulis.

Perbaikan bug yang tidak sesuai dengan kebutuhan di dokumen ini **bukan** CR dan tetap menjadi tanggung jawab pihak pengembang.

## 9. Lembar Persetujuan

Versi bertanda tangan disimpan terpisah dalam bentuk PDF (URS-Inventory.pdf). Pihak yang menandatangani:

| | Pihak Peminta | Pihak Pengembang | Mengetahui |
| --- | --- | --- | --- |
| Peran | Pemilik kebutuhan / User | Web Developer | Manager IT / Atasan |
| Nama | | | |
| Tanggal | | | |
