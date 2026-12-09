# Admin CRUD Kamar, Galeri, Fasilitas & Toggle Status

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Administrator dapat mengelola inventori kamar hotel (tambah, lihat/filter, ubah, hapus), mengatur fasilitas kamar, mengunggah gambar utama (file atau URL), serta mengganti status ketersediaan kamar (`Tersedia` ↔ `Terisi`) secara cepat.
Referensi: `AdminRoomController.php`, `routes/web.php`

# Acceptance Criteria

- [x] Admin dapat melihat daftar kamar dan memfilter berdasarkan `type_id`, `status`, dan kata kunci `search` (`name` / `room_number`)
- [x] Admin dapat menambah kamar baru beserta sinkronisasi fasilitas (`room_facilities`) dan gambar utama (`room_images`: file upload ke `storage/public/rooms`, `image_url`, atau fallback default Unsplash)
- [x] Admin dapat mengubah data kamar, mengganti pilihan fasilitas (`sync`/`detach`), dan memperbarui gambar utama
- [x] Admin dapat mengubah status kamar `Tersedia` ↔ `Terisi` dengan satu klik melalui endpoint `toggleStatus`
- [x] Admin dapat menghapus data kamar

Out of scope: Upload multi-gambar sekaligus dari form admin, manajemen master tabel `facilities` lewat panel admin

---

# Table

- **Table name:** `rooms`, `room_images`, `room_facilities`, `facilities`, `room_types`
- **Model:** `App\Models\Room`, `App\Models\RoomImage`, `App\Models\Facility`, `App\Models\RoomType`
- **Migration:**
  - `2026_11_24_000002_create_rooms_table.php`
  - `2026_11_24_000003_create_room_images_table.php`
  - `2026_11_24_000004_create_facilities_table.php`
  - `2026_11_24_000005_create_room_facilities_table.php`
- **Relasi:**
  - `Room` `belongsTo` `RoomType`
  - `Room` `hasMany` `RoomImage`, `hasOne` `primaryImage`
  - `Room` `belongsToMany` `Facility` (pivot `room_facilities` dengan unique index `['room_id', 'facility_id']`)
- **Kolom (`room_facilities`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `room_id` | `bigint unsigned` | No | - | FK ke `rooms.id` (`cascade`) |
| `facility_id` | `bigint unsigned` | No | - | FK ke `facilities.id` (`cascade`) |

# Controller & Route

- **Controller:** `App\Http\Controllers\AdminRoomController` (`index`, `create`, `store`, `edit`, `update`, `destroy`, `toggleStatus`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth`, `admin` | `admin.rooms.index` | `GET` | `/admin/rooms` |
| `web`, `auth`, `admin` | `admin.rooms.create` | `GET` | `/admin/rooms/create` |
| `web`, `auth`, `admin` | `admin.rooms.store` | `POST` | `/admin/rooms` |
| `web`, `auth`, `admin` | `admin.rooms.edit` | `GET` | `/admin/rooms/{room}/edit` |
| `web`, `auth`, `admin` | `admin.rooms.update` | `PUT/PATCH` | `/admin/rooms/{room}` |
| `web`, `auth`, `admin` | `admin.rooms.destroy` | `DELETE` | `/admin/rooms/{room}` |
| `web`, `auth`, `admin` | `admin.rooms.toggle` | `PATCH` | `/admin/rooms/{id}/toggle-status` |

- **Validasi (`store` & `update`):**
  - `room_type_id`: `required`, `exists:room_types,id`
  - `room_number`: `required`, `string`, `max:20`, `unique:rooms,room_number` (abaikan ID sendiri saat update)
  - `name`: `required`, `string`, `max:255`
  - `description`: `nullable`, `string`
  - `floor`: `required`, `integer`, `min:1`
  - `capacity`: `required`, `integer`, `min:1`
  - `size_m2`: `required`, `numeric`, `min:1`
  - `price_per_night`: `required`, `numeric`, `min:0`
  - `status`: `required`, `in:Tersedia,Terisi`
  - `facilities`: `nullable`, `array`; `facilities.*`: `exists:facilities,id`
  - `image_url`: `nullable`, `url`
  - `image_file`: `nullable`, `image`, `max:4096`
- **Hak akses:** Hanya `admin` (`auth`, `admin`)

# View (Blade)

- **File:**
  - `resources/views/admin/rooms/index.blade.php`
  - `resources/views/admin/rooms/create.blade.php`
  - `resources/views/admin/rooms/edit.blade.php`
- **Komponen:** Filter tipe/status/pencarian dan tabel daftar kamar dengan form toggle status cepat (`index`), form tambah kamar dengan checklist fasilitas & input file/URL gambar (`create`), dan form edit kamar (`edit`)

# Flow

1. Admin membuka `/admin/rooms` dan dapat memfilter kamar berdasarkan tipe, status, atau nama/nomor kamar.
2. Pada `create`/`store`, admin mengisi spesifikasi kamar, memilih fasilitas aktif, serta mengunggah `image_file` atau memasukkan `image_url`. Controller menyimpan `Room`, melakukan `sync` fasilitas, dan membuat record `RoomImage` utama (`is_primary = true`).
3. Pada `edit`/`update`, admin mengubah data kamar; jika checkbox `facilities` dikosongkan seluruhnya, controller memanggil `$room->facilities()->detach()`. Jika ada gambar baru, `primaryImage` diperbarui (atau dibuat baru jika belum ada).
4. Klik badge/tombol toggle status mengirimkan `PATCH /admin/rooms/{id}/toggle-status` yang membalikkan `Tersedia` ↔ `Terisi`.

# Code

`routes/web.php`
```php
Route::resource('rooms', AdminRoomController::class);
Route::patch('/rooms/{id}/toggle-status', [AdminRoomController::class, 'toggleStatus'])->name('rooms.toggle');
```

`app/Http/Controllers/AdminRoomController.php`
```php
public function toggleStatus($id)
{
    $room = Room::findOrFail($id);
    $newStatus = ($room->status === 'Tersedia') ? 'Terisi' : 'Tersedia';
    $room->update(['status' => $newStatus]);

    return back()->with('success', 'Status kamar ' . $room->room_number . ' diubah menjadi ' . $newStatus . '.');
}
```

---

# Edge Cases

- Admin mengosongkan semua checklist fasilitas saat edit: ditangani oleh cabang `else { $room->facilities()->detach(); }` agar relasi fasilitas benar-benar dibersihkan.
- Admin tidak mengisi `image_file` maupun `image_url` saat tambah kamar: sistem menggunakan URL gambar default Unsplash agar tampilan kamar tidak rusak.
- Menghapus kamar yang sudah memiliki riwayat booking: FK `bookings.room_id` memiliki `onDelete('cascade')`, sehingga seluruh data booking terkait kamar tersebut ikut terhapus di database.
- Upload file gambar baru saat edit: file gambar lama di storage belum dihapus otomatis sebelum menimpa `image_path` pada `primaryImage`.

# Testing

- [x] Tambah kamar dengan upload file gambar, URL gambar, dan tanpa gambar berjalan normal
- [x] Sinkronisasi fasilitas saat tambah dan lepas semua fasilitas saat edit berjalan normal
- [x] Toggle status mengubah `Tersedia` menjadi `Terisi` dan sebaliknya
- [x] Nomor kamar duplikat ditolak validasi `unique:rooms,room_number`

# Deployment

- [x] Jalankan `php artisan storage:link` agar file gambar kamar pada `storage/app/public/rooms` dapat diakses publik
- **Rollback:** Kembalikan `AdminRoomController.php` dan view `admin/rooms/*`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AdminRoomController` untuk CRUD kamar, fasilitas, gambar utama, dan `toggleStatus`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
