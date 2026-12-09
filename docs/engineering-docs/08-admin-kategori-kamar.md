# Admin CRUD Kategori Kamar (Room Types)

> **Status:** Done  
> **Priority:** Medium  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Administrator dapat mengelola daftar kategori kamar (`Standard`, `Deluxe`, `Family`, `Suite`, dll.) beserta harga dasar dan kapasitas default agar pengelompokan kamar di sisi admin dan tamu selalu terstruktur.
Referensi: `AdminRoomTypeController.php`, `routes/web.php`

# Acceptance Criteria

- [x] Admin dapat melihat daftar kategori kamar beserta jumlah kamar per kategori (`withCount('rooms')`)
- [x] Admin dapat menambah kategori kamar baru dengan nama unik
- [x] Admin dapat mengedit kategori kamar yang sudah ada
- [x] Sistem mencegah penghapusan kategori kamar apabila masih memiliki kamar terdaftar (`rooms_count > 0`)

Out of scope: Mengubah harga seluruh kamar di bawah kategori tertentu secara massal saat harga kategori diedit

---

# Table

- **Table name:** `room_types`
- **Model:** `App\Models\RoomType`
- **Migration:** `database/migrations/2026_11_24_000001_create_room_types_table.php`
- **Relasi:** `RoomType` `hasMany` `App\Models\Room`
- **Kolom (`room_types`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `name` | `varchar(50)` | No | - | Nama kategori unik |
| `description` | `text` | Yes | `null` | Deskripsi kategori kamar |
| `price_per_night` | `decimal(12,2)` | No | `0.00` | Harga dasar per malam |
| `capacity` | `int` | No | `2` | Kapasitas default tamu |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | Timestamp otomatis |

# Controller & Route

- **Controller:** `App\Http\Controllers\AdminRoomTypeController` (`index`, `create`, `store`, `edit`, `update`, `destroy`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth`, `admin` | `admin.room-types.index` | `GET` | `/admin/room-types` |
| `web`, `auth`, `admin` | `admin.room-types.create` | `GET` | `/admin/room-types/create` |
| `web`, `auth`, `admin` | `admin.room-types.store` | `POST` | `/admin/room-types` |
| `web`, `auth`, `admin` | `admin.room-types.edit` | `GET` | `/admin/room-types/{room_type}/edit` |
| `web`, `auth`, `admin` | `admin.room-types.update` | `PUT/PATCH` | `/admin/room-types/{room_type}` |
| `web`, `auth`, `admin` | `admin.room-types.destroy` | `DELETE` | `/admin/room-types/{room_type}` |

- **Validasi (`store` & `update`):**
  - `name`: `required`, `string`, `max:50`, `unique:room_types,name` (mengecualikan ID sendiri saat update)
  - `description`: `nullable`, `string`, `max:1000`
  - `price_per_night`: `required`, `numeric`, `min:0`
  - `capacity`: `required`, `integer`, `min:1`
- **Hak akses:** Hanya `admin` (`auth`, `admin`)

# View (Blade)

- **File:**
  - `resources/views/admin/room-types/index.blade.php`
  - `resources/views/admin/room-types/create.blade.php`
  - `resources/views/admin/room-types/edit.blade.php`
- **Komponen:** Tabel daftar kategori kamar dengan kolom jumlah kamar dan tombol Edit/Hapus (`index`), form tambah kategori (`create`), dan form edit kategori (`edit`)

# Flow

1. Admin membuka `/admin/room-types` untuk melihat seluruh kategori beserta jumlah kamar terdaftar.
2. Untuk menambah kategori, admin klik tambah → isi form → submit `POST /admin/room-types` → validasi & simpan → redirect ke `index` dengan flash message sukses.
3. Untuk mengubah, admin membuka form edit → submit `PUT/PATCH` → validasi dengan pengecualian unique pada ID terkait → update & redirect ke `index`.
4. Untuk menghapus, admin klik hapus (`DELETE`); controller mengecek `$roomType->rooms_count > 0`. Jika masih ada kamar, penghapusan dibatalkan dan muncul pesan error.

# Code

`routes/web.php`
```php
Route::resource('room-types', AdminRoomTypeController::class);
```

`app/Http/Controllers/AdminRoomTypeController.php`
```php
public function destroy($id)
{
    $roomType = RoomType::withCount('rooms')->findOrFail($id);

    if ($roomType->rooms_count > 0) {
        return redirect()->route('admin.room-types.index')
            ->with('error', 'Kategori "' . $roomType->name . '" tidak dapat dihapus karena masih memiliki ' . $roomType->rooms_count . ' kamar terdaftar.');
    }

    $typeName = $roomType->name;
    $roomType->delete();

    return redirect()->route('admin.room-types.index')
        ->with('success', 'Kategori kamar "' . $typeName . '" berhasil dihapus!');
}
```

---

# Edge Cases

- Penghapusan kategori yang masih direferensikan oleh tabel `rooms`: dicegah secara eksplisit sebelum `delete()` sehingga tidak memicu penghapusan berantai (`onDelete('cascade')`) secara tidak sengaja.
- Nama kategori duplikat saat create/update: ditolak validasi `unique`.

# Testing

- [x] Tambah, edit, dan hapus kategori kamar tanpa relasi kamar berhasil
- [x] Hapus kategori yang masih memiliki kamar ditolak dengan pesan error
- [x] Nama kategori duplikat atau harga negatif ditolak validasi

# Deployment

- [x] Jalankan `php artisan migrate` untuk tabel `room_types`
- **Rollback:** `php artisan migrate:rollback`, kembalikan `AdminRoomTypeController.php` dan view `admin/room-types/*`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AdminRoomTypeController` beserta validasi proteksi hapus kategori yang masih memiliki kamar
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
