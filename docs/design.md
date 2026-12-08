# Dokumen Desain — Aplikasi Inventaris (Inventory)

Versi 1.2 · 8 Desember 2026 · (nama penyusun) · Dokumen terkait: `docs/urs.md`, `docs/uiux.md`

| Versi | Tanggal | Perubahan |
| --- | --- | --- |
| 1.0 | 7 Desember 2026 | Versi pertama |
| 1.1 | 8 Desember 2026 | Menyesuaikan desain dengan perbaikan temuan UI/UX F-01 sampai F-19 (`docs/uiux.md` Bagian 13): tab status dan stok saat ini untuk approver, notifikasi keputusan ke pemohon, modal konfirmasi, validasi dengan nama field yang mudah dipahami, breadcrumb, dan menu `Stock Movements`. Bagian 2, 3, 5, 6, 7, 9, 11, dan 12 diperbarui; Bagian 13 ditambahkan. |
| 1.2 | 8 Desember 2026 | Menambahkan temuan UI/UX F-20 sampai F-23 (aksesibilitas form, label ikon, kontras teks sekunder, pemulihan baris permintaan) ke Bagian 12 dan 13. |

## 1. Tujuan Proyek

Proyek ini membangun aplikasi web berbasis Laravel untuk mencatat stok barang, mengelola permintaan barang dari karyawan beserta persetujuannya, dan mencatat setiap barang masuk dan keluar.

### Latar belakang

- Stok barang dicatat manual, sehingga jumlah di catatan sering berbeda dengan barang di gudang.
- Permintaan barang disampaikan lisan atau lewat pesan, tanpa riwayat siapa meminta dan siapa menyetujui.
- Barang yang hampir habis baru diketahui saat diminta.
- Pemakaian barang per departemen sulit direkap.

### Tujuan

1. Menyediakan **satu catatan stok** yang selalu sesuai dengan transaksi.
2. Menyediakan **alur permintaan dan persetujuan** barang yang tercatat.
3. **Mengurangi stok otomatis** saat permintaan disetujui, dan mencatat setiap pergerakan stok.
4. Memberi **peringatan stok rendah** sebelum barang habis.
5. Menampilkan **ringkasan pemakaian** per departemen dan pergerakan stok harian.

### Ruang lingkup

| Termasuk (v1.0) | Tidak termasuk (tahap lanjut) |
| --- | --- |
| Master data barang, kategori, satuan, departemen | Supplier, purchase order, penerimaan dari supplier |
| Permintaan barang, persetujuan, penolakan | Retur dan peminjaman barang |
| Pencatatan barang masuk; barang keluar otomatis dari persetujuan | Stock opname dan penyesuaian stok |
| Peringatan stok rendah dan dashboard | Laporan unduhan Excel/PDF |
| Role & permission, notifikasi di aplikasi | Notifikasi email, reset password, log aktivitas |

### Target pengguna

| Peran | Kebutuhan utama |
| --- | --- |
| Employee (karyawan) | Mengajukan permintaan barang dan memantau statusnya |
| Admin (Inventory Manager) | Mengelola master data, menyetujui/menolak permintaan, mencatat barang masuk |
| Super Admin | Semua hak Admin, ditambah mengatur permission per role dan memberi role Super Admin |

## 2. Daftar Fitur Inti

Prioritas: **P1** wajib ada di v1.0, **P2** penting di v1.0, **P3** pengembangan lanjutan. Kolom terakhir merujuk ke kebutuhan di URS.

| No | Modul | Fitur | Prioritas | URS |
| --- | --- | --- | --- | --- |
| 1 | Autentikasi | Login, logout, "ingat saya" | P1 | FR-01, FR-03 |
| 2 | Autentikasi | Registrasi mandiri sebagai Employee | P2 | FR-02 |
| 3 | User & Hak Akses | Atur role dan departemen user; proteksi role Super Admin | P1 | FR-04, FR-05 |
| 4 | User & Hak Akses | Atur permission per role | P1 | FR-06 |
| 5 | Master Data | CRUD kategori, satuan, departemen, barang | P1 | FR-07 s.d. FR-10 |
| 6 | Master Data | Cegah hapus data yang masih dipakai | P1 | FR-11 |
| 7 | Master Data | Cari, urutkan, dan paginasi daftar | P2 | FR-12 |
| 8 | Permintaan | Ajukan permintaan multi-barang | P1 | FR-13, FR-14, FR-15 |
| 9 | Persetujuan | Antrean per status (default Pending), stok saat ini di detail, setujui (kurangi stok) dengan modal ringkasan atau tolak dengan catatan | P1 | FR-16 s.d. FR-19 |
| 10 | Pergerakan Stok | Catat barang masuk, riwayat, filter In/Out | P1 | FR-20, FR-21 |
| 11 | Stok Rendah | Penanda, jumlah, dan filter stok rendah | P1 | FR-22 |
| 12 | Dashboard | Statistik, grafik 30 hari, pemakaian per departemen | P2 | FR-23, FR-24 |
| 13 | Notifikasi | Notifikasi permintaan baru ke approver, notifikasi keputusan ke pemohon, tandai dibaca | P2 | FR-25, FR-26; notifikasi ke pemohon mendukung US-02 (tambahan, lihat Bagian 13) |
| 14 | Konten | Blok teks pengumuman di dashboard dan halaman permintaan | P2 | FR-27 |
| 15 | Notifikasi | Notifikasi lewat email (saat ini hanya di aplikasi) | P3 | Di luar URS v1.0 |
| 16 | Autentikasi | Reset password dan penguncian login | P3 | Di luar URS v1.0 |
| 17 | Stok | Stock opname dan penyesuaian stok | P3 | Di luar URS v1.0 |
| 18 | Laporan | Unduh laporan stok dan pemakaian (Excel/PDF) | P3 | Di luar URS v1.0 |

## 3. Flowchart Alur Utama

Alur utama: user login, lalu sesuai perannya mengajukan permintaan (Employee) atau memproses permintaan dan stok (Admin).

```mermaid
flowchart TD
    A([Mulai]) --> B[/Input email dan password/]
    B --> C{Kredensial valid?}
    C -- Tidak --> B
    C -- Ya --> D[Tampilkan dashboard sesuai peran]
    D --> E{Peran user?}

    E -- Employee --> F[Buka form permintaan]
    F --> G[/Pilih barang dan jumlah/]
    G --> H{Data valid?}
    H -- Tidak --> G
    H -- Ya --> I[(Simpan permintaan status Pending)]
    I --> J[Kirim notifikasi ke approver]
    J --> K[Pantau status permintaan]
    K --> Z([Selesai])

    E -- Admin --> L{Aksi?}
    L -- Proses permintaan --> M[Buka tab Pending, lihat stok saat ini]
    M --> N{Disetujui?}
    N -- Tolak --> O[/Isi catatan penolakan/]
    O --> P[(Status Rejected)]
    N -- Setujui --> Q{Stok semua barang cukup?}
    Q -- Tidak --> R[Tampilkan pesan stok tidak cukup]
    R --> M
    Q -- Ya --> S[(Kurangi stok, catat pergerakan Out, status Approved)]
    L -- Barang masuk --> T[/Input barang, jumlah, tanggal/]
    T --> U[(Tambah stok, catat pergerakan In)]
    L -- Master data --> V[Kelola barang, kategori, satuan, departemen]
    P --> W[Kirim notifikasi keputusan ke pemohon]
    S --> W
    W --> Z
    U --> Z
    V --> Z
```

Simbol: oval = mulai/selesai, persegi = proses, belah ketupat = keputusan, jajaran genjang = input/output, silinder = penyimpanan data.

## 4. Use Case Diagram

Ada tiga aktor. Peran disusun bertingkat: Admin mewarisi hak Employee, dan Super Admin mewarisi hak Admin.

```mermaid
flowchart LR
    Employee(["👤 Employee"])
    Admin(["👤 Admin"])
    SuperAdmin(["👤 Super Admin"])

    subgraph SYS["Sistem Inventory"]
        UC1((Login))
        UC2((Registrasi))
        UC3((Ajukan permintaan))
        UC4((Lihat status permintaan))
        UC5((Setujui permintaan))
        UC6((Tolak permintaan))
        UC7((Kelola master data))
        UC8((Catat barang masuk))
        UC9((Lihat riwayat stok))
        UC10((Kelola blok konten))
        UC11((Atur role dan departemen user))
        UC12((Atur permission role))
        UC13((Lihat dashboard))
    end

    Employee --- UC1
    Employee --- UC2
    Employee --- UC3
    Employee --- UC4
    Employee --- UC13
    Admin --- UC5
    Admin --- UC6
    Admin --- UC7
    Admin --- UC8
    Admin --- UC9
    Admin --- UC10
    Admin --- UC11
    SuperAdmin --- UC12

    Admin -. "generalisasi" .-> Employee
    SuperAdmin -. "generalisasi" .-> Admin
    UC3 -. "«include» Login" .-> UC1
    UC5 -. "«include» cek stok" .-> UC9
```

| Aktor | Use case |
| --- | --- |
| Employee | Login, registrasi, ajukan permintaan, lihat status permintaan sendiri, lihat dashboard |
| Admin | Semua hak Employee + setujui/tolak permintaan, kelola master data, catat barang masuk, lihat riwayat stok, kelola blok konten, atur role dan departemen user (kecuali Super Admin) |
| Super Admin | Semua hak Admin + atur permission role, beri role Super Admin |

Catatan: Mermaid tidak punya notasi use case resmi, jadi aktor digambar sebagai kapsul dan use case sebagai lingkaran.

## 5. User Story dan User Journey

### User story

Format: *Sebagai [peran], saya ingin [tindakan], agar [manfaat].*

| ID | Peran | User story | Kriteria penerimaan |
| --- | --- | --- | --- |
| US-01 | Employee | Sebagai karyawan, saya ingin mengajukan beberapa barang dalam satu permintaan, agar tidak perlu mengisi form berulang kali. | Satu permintaan bisa berisi banyak baris; barang yang sama tidak boleh dua kali. |
| US-02 | Employee | Sebagai karyawan, saya ingin melihat status permintaan saya, agar tahu apakah barang bisa diambil. | Status Pending, Approved, atau Rejected tampil beserta catatan penolakan. |
| US-03 | Admin | Sebagai admin, saya ingin diberi tahu saat ada permintaan baru, agar bisa segera memprosesnya. | Notifikasi muncul di aplikasi dengan tautan ke permintaan. |
| US-04 | Admin | Sebagai admin, saya ingin stok berkurang otomatis saat menyetujui permintaan, agar catatan stok selalu benar. | Stok berkurang sesuai jumlah dan tercatat pergerakan Out. |
| US-05 | Admin | Sebagai admin, saya ingin persetujuan ditolak jika stok tidak cukup, agar stok tidak minus. | Muncul pesan barang mana yang kurang; stok tidak berubah. |
| US-06 | Admin | Sebagai admin, saya ingin menolak permintaan dengan alasan, agar karyawan tahu kenapa ditolak. | Catatan wajib diisi dan tampil di detail permintaan. |
| US-07 | Admin | Sebagai admin, saya ingin mencatat barang masuk, agar stok bertambah sesuai barang yang diterima. | Stok bertambah dan tercatat pergerakan In. |
| US-08 | Admin | Sebagai admin, saya ingin melihat barang yang stoknya rendah, agar bisa memesan ulang tepat waktu. | Ada penanda, jumlah di dashboard, dan filter stok rendah. |
| US-09 | Admin | Sebagai admin, saya ingin melihat pemakaian barang per departemen, agar bisa memantau konsumsi. | Dashboard menampilkan total barang keluar per departemen. |
| US-10 | Super Admin | Sebagai super admin, saya ingin mengatur permission tiap role, agar hak akses bisa disesuaikan tanpa mengubah kode. | Perubahan permission langsung berlaku untuk user dengan role tersebut. |

### User journey: Employee meminta barang sampai disetujui

| Tahap | Yang dilakukan user | Touchpoint di aplikasi | Perasaan / kendala | Peluang perbaikan |
| --- | --- | --- | --- | --- |
| 1. Mulai | Login, melihat dashboard | Dashboard: permintaan terakhir saya | Ingin tahu permintaan sebelumnya | Tampilkan status terakhir di paling atas |
| 2. Mengajukan | Membuka form, memilih barang dan jumlah | Halaman Item Requests → Create | Tidak tahu stok tersedia | Diterapkan: sisa stok dan satuan di pilihan barang, peringatan bila jumlah melebihi stok |
| 3. Menunggu | Menunggu keputusan | Daftar permintaan saya | Tidak ada kabar | Diterapkan: notifikasi ke pemohon saat diputuskan, termasuk alasan penolakan |
| 4. Diputuskan | Admin menyetujui atau menolak | Detail permintaan | Lega jika disetujui; bingung jika ditolak | Catatan penolakan yang jelas (sudah wajib) |
| 5. Mengambil | Mengambil barang di gudang | Di luar aplikasi | Perlu bukti persetujuan | Cetak bukti permintaan |

## 6. Activity Diagram

Dua activity diagram dengan swimlane: (a) mengajukan permintaan barang, (b) memproses permintaan.

### 6a. Mengajukan permintaan barang

```mermaid
flowchart TD
    subgraph U["Employee"]
        A1((●)) --> A2[Buka form permintaan]
        A3[Pilih barang dan jumlah, tambah baris]
        A4[Klik kirim]
        A8[Lihat detail permintaan]
        A8 --> A9((◉))
    end
    subgraph S["Sistem"]
        B0[Tampilkan barang aktif]
        B1{Data valid?}
        B2[Tampilkan pesan error]
        B3[Simpan permintaan Pending dan baris barang]
        B4[Kirim notifikasi ke semua approver]
    end
    A2 --> B0 --> A3 --> A4 --> B1
    B1 -- Tidak --> B2 --> A3
    B1 -- Ya --> B3 --> B4 --> A8
```

Validasi: minimal satu baris, barang harus aktif, jumlah minimal 1, dan barang tidak boleh muncul dua kali.

### 6b. Memproses permintaan

```mermaid
flowchart TD
    subgraph AD["Admin"]
        C1((●)) --> C2[Buka notifikasi atau tab Pending]
        C2b[Periksa kolom In stock di detail]
        C3{Setujui?}
        C3b[Konfirmasi di modal ringkasan]
        C4[Isi catatan penolakan]
        C9((◉))
    end
    subgraph S["Sistem"]
        D1[Kunci permintaan dan barang]
        D2{Masih Pending?}
        D3{Stok semua barang cukup?}
        D4[Kurangi stok dan catat pergerakan Out]
        D5[Status Approved]
        D6[Status Rejected dengan catatan]
        D7[Tampilkan pesan error, tidak ada perubahan]
        D8[Kirim notifikasi keputusan ke pemohon]
    end
    C2 --> C2b --> C3
    C3 -- Ya --> C3b --> D1 --> D2
    D2 -- Tidak --> D7
    D2 -- Ya --> D3
    D3 -- Tidak --> D7
    D3 -- Ya --> D4 --> D5 --> D8 --> C9
    C3 -- Tidak --> C4 --> D6 --> D8
    D7 --> C9
```

## 7. Sequence Diagram

Dua skenario yang paling penting: (a) menyetujui permintaan, (b) mencatat barang masuk.

### 7a. Menyetujui permintaan

```mermaid
sequenceDiagram
    autonumber
    actor Ad as Admin
    participant UI as Halaman Detail Permintaan (Blade)
    participant C as ItemRequestController
    participant A as ApproveItemRequestAction
    participant DB as Database (MySQL)

    Ad->>UI: Klik Approve
    UI-->>Ad: Modal konfirmasi berisi ringkasan barang dan jumlah
    Ad->>UI: Klik Approve di modal (tombol menjadi "Saving…")
    UI->>C: POST /admin/item-requests/{id}/approve
    C->>C: Cek permission Approve:ItemRequest
    alt Tidak punya akses
        C-->>UI: 403 Forbidden
    else Punya akses
        C->>A: handle(itemRequest, admin)
        A->>DB: BEGIN, lalu SELECT item_requests ... FOR UPDATE
        alt Status bukan Pending
            A-->>C: ItemRequestAlreadyDecidedException
            C-->>UI: Pesan "already been decided"
        else Pending
            A->>DB: SELECT items ... FOR UPDATE
            A->>A: Bandingkan stok dengan total jumlah per barang
            alt Stok tidak cukup
                A->>DB: ROLLBACK
                A-->>C: InsufficientStockException
                C-->>UI: Pesan stok tidak cukup
            else Stok cukup
                A->>DB: UPDATE items SET quantity = quantity - n
                A->>DB: INSERT stock_movements (type = out)
                A->>DB: UPDATE item_requests SET status = approved
                A->>DB: COMMIT
                C->>DB: INSERT notifications (ItemRequestDecided untuk pemohon)
                C-->>UI: Pesan "Request approved"
            end
        end
    end
```

Penguncian baris (`FOR UPDATE`) mencegah dua persetujuan bersamaan mengurangi stok dua kali. Notifikasi ke pemohon dikirim dari controller setelah keputusan berhasil, tidak dari observer, karena penolakan memakai `UPDATE` bersyarat yang tidak memicu event model. Notifikasi tidak dikirim bila approver memutuskan permintaannya sendiri.

### 7b. Mencatat barang masuk

```mermaid
sequenceDiagram
    autonumber
    actor Ad as Admin
    participant UI as Form Stock Movement (Blade)
    participant C as StockMovementController
    participant DB as Database (MySQL)

    Ad->>UI: Isi barang, jumlah, tanggal, catatan
    UI->>C: POST /admin/stock-movements
    C->>C: Cek policy create dan validasi input
    alt Input tidak valid
        C-->>UI: Kembali dengan pesan error
    else Valid
        C->>DB: BEGIN
        C->>DB: INSERT stock_movements (type = in)
        C->>DB: UPDATE items SET quantity = quantity + n
        C->>DB: COMMIT
        C-->>UI: Redirect ke riwayat, pesan "Stock movement recorded"
    end
```

## 8. State Machine Diagram

Status permintaan barang hanya bisa berpindah sekali dari Pending. Permintaan yang sudah diputuskan bersifat final.

```mermaid
stateDiagram-v2
    [*] --> Pending : karyawan mengajukan
    Pending --> Approved : approver menyetujui (stok cukup)
    Pending --> Pending : persetujuan gagal, stok tidak cukup
    Pending --> Rejected : approver menolak dengan catatan
    Approved --> [*]
    Rejected --> [*]

    note right of Approved
        Stok sudah berkurang dan
        pergerakan Out tercatat
    end note
```

| Status | Arti | Siapa yang bisa mengubah |
| --- | --- | --- |
| Pending | Menunggu keputusan | Approver (setujui atau tolak) |
| Approved | Disetujui; stok sudah dikurangi | Tidak ada (final) |
| Rejected | Ditolak dengan catatan | Tidak ada (final) |

## 9. DFD (Data Flow Diagram)

### 9a. DFD Level 0 (Diagram Konteks)

```mermaid
flowchart LR
    EM[Employee]
    AD[Admin]
    SA[Super Admin]
    P0(("0<br/>Sistem<br/>Inventory"))

    EM -- "data registrasi, permintaan barang" --> P0
    P0 -- "status permintaan, notifikasi keputusan, daftar barang aktif dan stoknya" --> EM
    AD -- "master data, keputusan permintaan, barang masuk, konten" --> P0
    P0 -- "notifikasi permintaan, stok, riwayat, ringkasan dashboard" --> AD
    SA -- "permission role, role user" --> P0
    P0 -- "daftar role dan permission" --> SA
```

### 9b. DFD Level 1

```mermaid
flowchart TB
    EM[Employee]
    AD[Admin]
    SA[Super Admin]

    P1(("1.0<br/>Kelola<br/>User & Akses"))
    P2(("2.0<br/>Kelola<br/>Master Data"))
    P3(("3.0<br/>Kelola<br/>Permintaan"))
    P4(("4.0<br/>Proses<br/>Persetujuan"))
    P5(("5.0<br/>Kelola<br/>Stok"))
    P6(("6.0<br/>Notifikasi"))
    P7(("7.0<br/>Dashboard"))

    D1[(D1 Users, Roles, Permissions)]
    D2[(D2 Items, Categories, Units, Departments)]
    D3[(D3 Item Requests & Lines)]
    D4[(D4 Stock Movements)]
    D5[(D5 Notifications)]

    EM -- "login, registrasi" --> P1
    SA -- "role, permission" --> P1
    AD -- "role & departemen user" --> P1
    P1 <--> D1
    AD -- "data master" --> P2
    P2 <--> D2
    EM -- "permintaan barang" --> P3
    D2 -- "barang aktif" --> P3
    P3 --> D3
    P3 -- "permintaan baru" --> P6
    D1 -- "daftar approver" --> P6
    P6 --> D5
    D5 -- "notifikasi permintaan baru" --> AD
    P4 -- "keputusan" --> P6
    D5 -- "notifikasi keputusan" --> EM
    D2 -- "stok saat ini" --> P4
    AD -- "keputusan" --> P4
    D3 -- "baris permintaan" --> P4
    P4 -- "status baru" --> D3
    P4 -- "pengurangan stok" --> D2
    P4 -- "pergerakan Out" --> D4
    AD -- "barang masuk" --> P5
    P5 -- "penambahan stok" --> D2
    P5 -- "pergerakan In" --> D4
    D2 -- "stok & stok rendah" --> P7
    D3 -- "permintaan Pending" --> P7
    D4 -- "pergerakan 30 hari" --> P7
    P7 -- "ringkasan" --> AD
    P7 -- "permintaan terakhir" --> EM
```

Notasi: kotak = entitas eksternal, lingkaran = proses, silinder = data store, panah = aliran data beserta nama datanya.

## 10. ERD (Entity Relationship Diagram)

Database inti terdiri dari 9 tabel aplikasi, ditambah tabel role dan permission dari paket `spatie/laravel-permission` (`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`) dan tabel bawaan Laravel (sesi, cache, antrean).

```mermaid
erDiagram
    DEPARTMENTS |o--o{ USERS : "menaungi"
    CATEGORIES ||--o{ ITEMS : "mengelompokkan"
    UNIT_OF_MEASURES ||--o{ ITEMS : "menjadi satuan"
    USERS ||--o{ ITEM_REQUESTS : "mengajukan"
    DEPARTMENTS ||--o{ ITEM_REQUESTS : "asal permintaan"
    USERS |o--o{ ITEM_REQUESTS : "memutuskan"
    ITEM_REQUESTS ||--|{ ITEM_REQUEST_LINES : "berisi"
    ITEMS ||--o{ ITEM_REQUEST_LINES : "diminta"
    ITEMS ||--o{ STOCK_MOVEMENTS : "bergerak"
    ITEM_REQUESTS |o--o{ STOCK_MOVEMENTS : "menghasilkan"
    DEPARTMENTS |o--o{ STOCK_MOVEMENTS : "pemakai"
    USERS ||--o{ STOCK_MOVEMENTS : "mencatat"
    USERS ||--o{ NOTIFICATIONS : "menerima"

    USERS {
        bigint id PK
        bigint department_id FK "nullable"
        string name
        string email UK
        string password
        timestamp created_at
    }
    DEPARTMENTS {
        bigint id PK
        string name UK
        string code UK "nullable"
    }
    CATEGORIES {
        bigint id PK
        string name UK
        string code UK "nullable"
    }
    UNIT_OF_MEASURES {
        bigint id PK
        string name UK
        string symbol UK
    }
    ITEMS {
        bigint id PK
        bigint category_id FK
        bigint unit_of_measure_id FK
        string name
        string sku UK "nullable"
        int quantity "unsigned, default 0"
        int minimum_quantity "unsigned, default 0"
        text description
        boolean is_active
    }
    ITEM_REQUESTS {
        bigint id PK
        bigint user_id FK
        bigint department_id FK
        string status "pending, approved, rejected"
        timestamp requested_at
        bigint decided_by FK "nullable"
        timestamp decided_at
        text notes
        text decision_notes
    }
    ITEM_REQUEST_LINES {
        bigint id PK
        bigint item_request_id FK
        bigint item_id FK
        int quantity "unsigned"
    }
    STOCK_MOVEMENTS {
        bigint id PK
        bigint item_id FK
        string type "in, out"
        int quantity "unsigned"
        bigint item_request_id FK "nullable"
        bigint department_id FK "nullable"
        bigint performed_by FK
        string note
        timestamp moved_at
    }
    CONTENT_BLOCKS {
        bigint id PK
        string key UK "dashboard-banner, request-page-notice"
        string title
        longtext body
        boolean is_visible
    }
    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
    }
```

Aturan hapus di level database:

| Relasi | Saat induk dihapus |
| --- | --- |
| `items` → `categories`, `unit_of_measures` | Ditolak (restrict) |
| `item_request_lines` → `items`; `stock_movements` → `items` | Ditolak (restrict) |
| `item_requests` → `users`, `departments` | Ditolak (restrict) |
| `item_request_lines` → `item_requests` | Ikut terhapus (cascade) |
| `users.department_id`, `stock_movements.department_id`, `stock_movements.item_request_id`, `item_requests.decided_by` | Diisi null |

Aplikasi mengecek relasi ini lebih dulu dan menampilkan pesan, sehingga user tidak melihat error database (FR-11).

## 11. Class Diagram

Class utama mengikuti struktur Laravel: Model (Eloquent), Enum, Action untuk logika bisnis, Policy untuk hak akses, dan Observer untuk notifikasi.

```mermaid
classDiagram
    direction TB

    class User {
        +int id
        +int department_id
        +string name
        +string email
        +department() BelongsTo
        +hasRole(string role) bool
        +can(string ability) bool
    }
    class Department {
        +int id
        +string name
        +string code
        +users() HasMany
        +itemRequests() HasMany
    }
    class Category {
        +int id
        +string name
        +string code
        +items() HasMany
    }
    class UnitOfMeasure {
        +int id
        +string name
        +string symbol
        +items() HasMany
    }
    class Item {
        +int id
        +string name
        +string sku
        +int quantity
        +int minimum_quantity
        +bool is_active
        +category() BelongsTo
        +unitOfMeasure() BelongsTo
        +requestLines() HasMany
        +stockMovements() HasMany
        +isLowStock() bool
        +scopeLowStock(Builder q) Builder
    }
    class ItemRequest {
        +int id
        +ItemRequestStatus status
        +datetime requested_at
        +datetime decided_at
        +string notes
        +string decision_notes
        +user() BelongsTo
        +department() BelongsTo
        +decidedBy() BelongsTo
        +lines() HasMany
        +stockMovements() HasMany
        +scopePending(Builder q) Builder
    }
    class ItemRequestLine {
        +int id
        +int quantity
        +item() BelongsTo
    }
    class StockMovement {
        +int id
        +StockMovementType type
        +int quantity
        +datetime moved_at
        +item() BelongsTo
        +itemRequest() BelongsTo
        +performedBy() BelongsTo
    }
    class ItemRequestStatus {
        <<enumeration>>
        Pending
        Approved
        Rejected
    }
    class StockMovementType {
        <<enumeration>>
        In
        Out
    }
    class ApproveItemRequestAction {
        +handle(ItemRequest r, User approver) void
    }
    class ItemRequestObserver {
        +created(ItemRequest r) void
    }
    class NewItemRequestSubmitted {
        <<notification>>
        +via() array
        +toDatabase() array
    }
    class ItemRequestDecided {
        <<notification>>
        +via() array
        +toDatabase() array
    }
    class ItemRequestController {
        +index() View
        +show(ItemRequest r) View
        +approve(ItemRequest r, ApproveItemRequestAction a) RedirectResponse
        +reject(RejectItemRequestRequest q, ItemRequest r) RedirectResponse
        -approvalSummary(ItemRequest r) string
        -notifyRequester(ItemRequest r) void
    }
    class ItemRequestPolicy {
        +viewAny(User u) bool
        +view(User u, ItemRequest r) bool
        +create(User u) bool
    }

    Department "1" --> "*" User
    Category "1" --> "*" Item
    UnitOfMeasure "1" --> "*" Item
    User "1" --> "*" ItemRequest : mengajukan
    Department "1" --> "*" ItemRequest
    ItemRequest "1" *-- "1..*" ItemRequestLine
    ItemRequestLine "*" --> "1" Item
    Item "1" o-- "*" StockMovement
    ItemRequest "1" --> "*" StockMovement : menghasilkan Out
    ItemRequest --> ItemRequestStatus
    StockMovement --> StockMovementType
    ApproveItemRequestAction ..> ItemRequest : mengubah status
    ApproveItemRequestAction ..> StockMovement : membuat
    ApproveItemRequestAction ..> Item : mengurangi stok
    ItemRequestObserver ..> NewItemRequestSubmitted : mengirim
    ItemRequestController ..> ApproveItemRequestAction : memakai
    ItemRequestController ..> ItemRequestDecided : mengirim ke pemohon
    ItemRequestPolicy ..> ItemRequest : mengotorisasi
```

Simbol relasi: `*--` komposisi (baris tidak bisa berdiri tanpa permintaan), `o--` agregasi, `-->` asosiasi, `..>` dependensi.

`ItemRequestController::index()` menerima parameter `status` (`all`, `pending`, `approved`, `rejected`). Defaultnya `pending` bagi user yang punya `Approve:ItemRequest` dan `all` bagi yang lain; nilai lain kembali ke default. Jumlah per status dihitung dengan cakupan yang sama dengan daftar (Employee hanya miliknya, FR-15).

Setiap Form Request mendefinisikan `attributes()` dan `messages()` agar pesan validasi memakai nama field yang dipahami pengguna (`Please select a category.`), bukan nama kolom database.

Setiap entitas punya Policy di `app/Policies` dengan permission berformat `{Ability}:{Entity}` (misalnya `Update:Item`, `Approve:ItemRequest`). Super Admin melewati semua pengecekan lewat `Gate::before`.

## 12. Component Diagram

Aplikasi berupa monolit Laravel: halaman dirender di server dengan Blade, tanpa API terpisah dan tanpa build step frontend.

```mermaid
flowchart TB
    subgraph CLIENT["Browser (Client)"]
        direction LR
        C1["«component»<br/>Halaman Blade<br/>Bootstrap 5 (CDN)"]
        C2["«component»<br/>Script & Style<br/>public/js/app.js, public/css/app.css"]
        C2 --> C1
    end

    subgraph SERVER["Server Aplikasi (Laravel 13)"]
        direction LR
        S1["«component»<br/>Web Controllers<br/>routes/web.php, /admin"]
        S2["«component»<br/>Otorisasi<br/>Policies + spatie/laravel-permission"]
        S3["«component»<br/>Validasi<br/>Form Requests"]
        S4["«component»<br/>Logika Stok<br/>ApproveItemRequestAction"]
        S5["«component»<br/>Notifikasi<br/>Observer + Controller + Database Notification"]
        S6["«component»<br/>Blade Components<br/>layout, header + breadcrumb, modal, form, chart"]
        S1 --> S2
        S1 --> S3
        S1 --> S4
        S1 --> S6
        S4 --> S5
        S1 --> S5
    end

    subgraph DATA["Penyimpanan"]
        DB[("MySQL<br/>master data, permintaan, stok, notifikasi, sesi")]
    end

    C1 -- "HTTPS, form POST + CSRF" --> S1
    S4 --> DB
    S1 --> DB
    S5 --> DB
```

| Komponen | Teknologi | Tanggung jawab |
| --- | --- | --- |
| Halaman Blade | Blade + Bootstrap 5 | Tampilan semua halaman, render di server |
| Script & Style | JavaScript dan CSS statis di `public/` | Interaksi kecil: tambah/hapus baris permintaan (`Remove` tersembunyi bila satu baris), peringatan stok, modal konfirmasi untuk form ber-`data-confirm`, tombol submit `Saving…`. Gaya tampilan dengan warna primary `#1b7423` (kontras 5,88). Tanpa JavaScript form tetap bekerja. |
| Web Controllers | Laravel Controller | CRUD, alur permintaan, dashboard |
| Otorisasi | Policy + spatie/laravel-permission | Cek hak akses setiap aksi di server |
| Validasi | Form Request | Validasi input; `attributes()` dan `messages()` untuk pesan yang mudah dipahami |
| Logika Stok | Action class + transaksi database | Persetujuan, pengurangan stok, pencatatan pergerakan |
| Notifikasi | Model Observer, controller, Laravel Notification (channel database) | `NewItemRequestSubmitted` ke approver (observer); `ItemRequestDecided` ke pemohon setelah approve atau reject (controller) |
| Blade Components | Komponen di `resources/views/components` | Elemen UI yang dipakai ulang, termasuk `page-header` dengan breadcrumb dan `confirm-modal`. Komponen `text-input`, `select`, dan `textarea` membaca error dari nama field (`lines[0][item_id]` menjadi `lines.0.item_id`) lalu menambahkan `is-invalid`, `aria-invalid`, dan `aria-describedby` yang menunjuk ke `x-input-error` |
| MySQL | MySQL 8 | Semua data aplikasi |

## 13. Penyesuaian dari Temuan UI/UX

Evaluasi di `docs/uiux.md` menghasilkan 23 temuan; semuanya sudah diperbaiki dan diuji otomatis. Tabel ini memetakan perubahan desain ke URS.

| Temuan | Perubahan | URS |
| --- | --- | --- |
| F-01 | Pagination memakai view Bootstrap 5 | FR-12 |
| F-02, F-03 | Sidebar `offcanvas-lg` dan layout responsif untuk mobile, tablet, TV | NFR-13 (melampaui batas minimum 1366×768) |
| F-04 | Stok dan satuan di pilihan barang, peringatan bila jumlah melebihi stok; permintaan tetap boleh dikirim | FR-13, FR-17 |
| F-05, F-06, F-07, F-11 | Warna dengan kontras minimal 4,5:1 (WCAG 2.1 AA); primary `#1b7423`; ring fokus dan checkbox hijau brand | Tidak ada FR khusus; kualitas antarmuka |
| F-08 | Modal konfirmasi untuk Delete dan Approve; Reject dikonfirmasi lewat panel alasan | FR-11, FR-16, FR-18 |
| F-09, F-10 | Nama field yang mudah dipahami di pesan validasi; ringkasan error satu kalimat | FR-13, NFR-14 |
| F-12 | Pesan saat grafik kosong | FR-23 |
| F-13 | Menu dan judul `Stock Movements`, sesuai istilah "pergerakan stok" | FR-20, FR-21 |
| F-14 | `Remove` tersembunyi bila hanya ada satu baris | FR-13 |
| F-15 | Tab status (default Pending bagi approver) dan kolom stok saat ini di detail | FR-15, FR-16, FR-17 |
| F-16 | Tombol submit nonaktif dan bertuliskan `Saving…` saat form dikirim | FR-19 (mengurangi kiriman ganda) |
| F-17 | Breadcrumb di halaman detail, create, dan edit | FR-12 |
| F-18 | `My Recent Requests` diurutkan `requested_at`, lalu `id` menurun | FR-24 |
| F-19 | Notifikasi keputusan ke pemohon | Tambahan di luar FR-25 (yang hanya mewajibkan notifikasi ke approver); mendukung US-02 |
| F-20, F-21 | Field yang error terhubung ke pesannya (`aria-invalid`, `aria-describedby`); label untuk ikon dan penanda wajib | Tidak ada FR khusus; kualitas antarmuka |
| F-22 | Teks sekunder `#565e64` (kontras minimal 4,94) | Tidak ada FR khusus; kualitas antarmuka |
| F-23 | Baris permintaan dipulihkan dari input lama setelah error validasi, dengan error per baris | FR-13 |

Bahasa antarmuka tetap Inggris (NFR-14). Pengujian ada di `tests/Feature/ItemRequestQueueTest.php`, `tests/Feature/UiUsabilityFixesTest.php`, `tests/Feature/UiBacklogFixesTest.php`, dan `tests/Feature/UiAccessibilityFollowUpTest.php`.
