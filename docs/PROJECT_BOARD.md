# Project Board — Wikrama Hotel

> [!IMPORTANT]
> **Rancangan Proyek**
>
> - **Product Docs:** [tugasCBT_hotel_smkwikrama.docx](../../../../tugasCBT_hotel_smkwikrama.docx) — *Wikrama Hotel: Sistem Pemesanan Kamar Online* (Desain UI/UX Figma Make: [Wikrama Hotel UI/UX Design](https://www.figma.com/make/IRYockN3atAyajEMAHvNai/Wikrama-Hotel-UI-UX-Design))
> - **ERD:** [drawSQL-image-export-2026-09-29.webp](../../../../drawSQL-image-export-2026-09-29.webp) & skema SQL aktual di [wikrama_hotel.sql](../wikrama_hotel.sql)
> - **Flow App:** [Flowchart_Wikrama_Hotel.png](../../../../Flowchart_Wikrama_Hotel.png)
>
> > **Engineering Docs**  
> > Gunakan [TEMPLATE_ENGINEERING_DOCS.md](./TEMPLATE_ENGINEERING_DOCS.md) sebagai acuan struktur dokumen untuk setiap fitur baru. Dokumen ini **wajib diperbarui secara berkala** selama proses pemrograman (coding) berlangsung.
>
> *Satu card engineering docs di bawah digunakan untuk satu fitur atau satu halaman sistem yang dibuat.*

---

## Ringkasan Arsitektur & Rancangan

### 1. Entity Relationship Diagram (ERD Aktual)

```mermaid
erDiagram
    users ||--o{ bookings : "memiliki"
    room_types ||--o{ rooms : "mengkategorikan"
    rooms ||--o{ room_images : "memiliki"
    rooms ||--o{ bookings : "dipesan_pada"
    rooms }o--o{ facilities : "memiliki (pivot: room_facilities)"

    users {
        bigint id PK
        string name
        string email UK
        string phone
        string profile_photo
        enum role "admin | user"
        timestamp email_verified_at
        string password
    }

    room_types {
        bigint id PK
        string name UK
        text description
        decimal price_per_night
        int capacity
    }

    rooms {
        bigint id PK
        bigint room_type_id FK
        string room_number UK
        string name
        text description
        int floor
        int capacity
        decimal size_m2
        decimal price_per_night
        enum status "Tersedia | Terisi"
    }

    room_images {
        bigint id PK
        bigint room_id FK
        string image_path
        boolean is_primary
        int sort_order
    }

    facilities {
        bigint id PK
        string name
        text description
        string icon
        boolean is_active
    }

    room_facilities {
        bigint id PK
        bigint room_id FK
        bigint facility_id FK
    }

    bookings {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint room_id FK
        string guest_name
        string guest_phone
        int guest_count
        date check_in
        date check_out
        int nights
        decimal subtotal
        decimal tax_service
        decimal total_payment
        text notes
        enum status "Pending | Confirmed | Cancelled | Completed"
    }
```

### 2. Flow Aplikasi (User & Admin)

```mermaid
flowchart LR
    A["Home / Publik"] --> B{"Sudah Login?"}
    B -- "Belum" --> C["Register / Login"]
    C --> D{"Role Akun"}
    B -- "Sudah" --> D
    D -- "user" --> E["Daftar Kamar (/kamar)"]
    E --> F["Detail Kamar (/kamar/{id})"]
    F --> G["Form Booking (/booking)"]
    G --> H["Booking Berhasil (/booking-sukses/{code})"]
    H --> I["Dashboard Tamu (/dashboard)"]
    D -- "admin" --> J["Admin Dashboard (/admin/dashboard)"]
    J --> K["Kelola Kategori (/admin/room-types)"]
    J --> L["Kelola Kamar (/admin/rooms)"]
    J --> M["Kelola Booking (/admin/bookings)"]
    J --> N["Data Pengguna (/admin/users)"]
```

---

## Board Tugas & Engineering Docs

| Fitur / Halaman Sistem | Status | Priority | Progress | Start Date | End Date | Dokumen Engineering |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Autentikasi (Register, Login, Logout & Middleware)** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [01-autentikasi-register-login.md](./engineering-docs/01-autentikasi-register-login.md) |
| **Halaman Publik (Home, Tentang Kami, Kontak)** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [02-halaman-publik-home.md](./engineering-docs/02-halaman-publik-home.md) |
| **Daftar Kamar & Pencarian / Filter** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [03-daftar-kamar-filter.md](./engineering-docs/03-daftar-kamar-filter.md) |
| **Detail Kamar & Kalkulasi Estimasi Harga** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [04-detail-kamar.md](./engineering-docs/04-detail-kamar.md) |
| **Form Pemesanan Kamar & Booking Berhasil** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [05-pemesanan-kamar-booking.md](./engineering-docs/05-pemesanan-kamar-booking.md) |
| **Dashboard Tamu, Pembatalan Booking & Profil** | In progress | High | 85% | 2026-11-24 | 2026-12-08 | [06-dashboard-tamu-profil.md](./engineering-docs/06-dashboard-tamu-profil.md) |
| **Admin Dashboard & Statistik Hotel** | Done | Medium | 100% | 2026-11-24 | 2026-11-25 | [07-admin-dashboard.md](./engineering-docs/07-admin-dashboard.md) |
| **Admin CRUD Kategori Kamar (Room Types)** | Done | Medium | 100% | 2026-11-24 | 2026-11-25 | [08-admin-kategori-kamar.md](./engineering-docs/08-admin-kategori-kamar.md) |
| **Admin CRUD Kamar, Galeri, Fasilitas & Toggle Status** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [09-admin-kelola-kamar.md](./engineering-docs/09-admin-kelola-kamar.md) |
| **Admin Kelola Booking & Update Status** | Done | High | 100% | 2026-11-24 | 2026-11-25 | [10-admin-kelola-booking.md](./engineering-docs/10-admin-kelola-booking.md) |
| **Admin Daftar Pengguna (Users)** | Done | Low | 100% | 2026-11-24 | 2026-11-25 | [11-admin-kelola-pengguna.md](./engineering-docs/11-admin-kelola-pengguna.md) |

---

## Panduan Pembaruan Berkala Selama Coding

1. **Sebelum mulai mengerjakan fitur baru atau mengubah fitur lama:** Salin [TEMPLATE_ENGINEERING_DOCS.md](./TEMPLATE_ENGINEERING_DOCS.md) atau buka dokumen fitur terkait, lalu catat perubahan rencana pada bagian `Objective`, `Acceptance Criteria`, dan `Changelog & Catatan`.
2. **Saat menulis kode (migration, model, route, controller, view):** Segera perbarui bagian `Table`, `Controller & Route`, `View (Blade)`, `Flow`, dan `Code` agar dokumentasi selalu sinkron dengan codebase.
3. **Saat menemukan bug atau kondisi khusus:** Tambahkan temuan ke bagian `Edge Cases` dan skenario pengujiannya ke bagian `Testing`.
4. **Sebelum memindahkan status ke `Done`:** Pastikan seluruh item pada `Definition of Done` sudah tercentang dan tabel status pada `PROJECT_BOARD.md` diperbarui.
