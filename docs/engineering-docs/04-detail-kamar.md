# Detail Kamar & Kalkulasi Estimasi Harga

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Pengguna yang sudah login dapat melihat informasi lengkap kamar (galeri foto, deskripsi, kapasitas, luas, fasilitas, dan kamar terkait) serta mensimulasikan estimasi biaya menginap sebelum melanjutkan ke form booking.
Referensi: [tugasCBT_hotel_smkwikrama.docx](../../../../../tugasCBT_hotel_smkwikrama.docx) (bagian 7.3)

# Acceptance Criteria

- [x] Halaman detail kamar menampilkan data lengkap kamar berdasarkan `id` (mengembalikan 404 jika `id` tidak ditemukan)
- [x] Galeri foto kamar dari `room_images` (diurutkan sesuai `sort_order`) dan daftar fasilitas kamar ditampilkan
- [x] Panel pemesanan memungkinkan input tanggal `check_in`, `check_out`, serta `guest_count` dan menghitung estimasi subtotal + pajak & layanan 10%
- [x] Tombol "Booking Sekarang" meneruskan parameter `room_id`, `check_in`, `check_out`, dan `guest_count` ke `booking.create`
- [x] Bagian bawah menampilkan maksimal 3 kamar terkait (`relatedRooms`) dengan `room_type_id` yang sama

Out of scope: Cek konflik jadwal booking kamar pada tanggal tertentu secara langsung di halaman detail

---

# Table

- **Table name:** `rooms`, `room_types`, `room_images`, `facilities`, `room_facilities`
- **Model:** `App\Models\Room`, `App\Models\RoomImage`, `App\Models\Facility`, `App\Models\RoomType`
- **Migration:**
  - `2026_11_24_000002_create_rooms_table.php`
  - `2026_11_24_000003_create_room_images_table.php`
  - `2026_11_24_000005_create_room_facilities_table.php`
- **Relasi:** `Room` `belongsTo` `RoomType`, `hasMany` `RoomImage` (`orderBy('sort_order')`), `belongsToMany` `Facility`
- **Kolom (`room_images`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `room_id` | `bigint unsigned` | No | - | FK ke `rooms.id` (`cascade`) |
| `image_path` | `varchar(255)` | No | - | URL eksternal atau path storage lokal |
| `is_primary` | `boolean` | No | `0` | Penanda foto utama kamar |
| `sort_order` | `int` | No | `0` | Urutan tampilan galeri |

# Controller & Route

- **Controller:** `App\Http\Controllers\HomeController@roomDetail`

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `login.booking` | `rooms.detail` | `GET` | `/kamar/{id}` |

- **Validasi:** Validasi tanggal/jumlah tamu dilakukan pada form frontend dan divalidasi ulang di server saat `POST /booking`
- **Hak akses:** Wajib login (`RequireLoginForBooking`)

# View (Blade)

- **File:** `resources/views/frontend/room-detail.blade.php`
- **Komponen:** Breadcrumb navigasi (`Home` → `Kamar` → nama kamar), galeri foto utama & thumbnail, daftar fasilitas kamar, form estimasi booking (`#bookingForm` mengarah ke `GET /booking`), panel rincian harga JS (subtotal, tax & service 10%, total), dan grid `relatedRooms`

# Flow

1. User mengklik salah satu kamar pada halaman Home atau Daftar Kamar (`/kamar`).
2. Middleware `login.booking` memastikan user sudah terautentikasi.
3. `HomeController@roomDetail($id)` memuat `Room` beserta relasi `roomType`, `images`, dan `facilities` via `findOrFail($id)`, serta mengambil hingga 3 `relatedRooms` bertipe sama.
4. User memilih tanggal `check_in`, `check_out`, dan jumlah tamu pada panel kanan; JavaScript menghitung estimasi biaya menginap secara real-time.
5. User menekan tombol booking yang mengirim form `GET` ke `route('booking.create')` dengan membawa `room_id`, `check_in`, `check_out`, dan `guest_count`.

# Code

`routes/web.php`
```php
Route::get('/kamar/{id}', [HomeController::class, 'roomDetail'])->name('rooms.detail');
```

`app/Http/Controllers/HomeController.php`
```php
public function roomDetail($id)
{
    $room = Room::with(['roomType', 'images', 'facilities'])->findOrFail($id);
    $relatedRooms = Room::with(['roomType', 'images'])
        ->where('room_type_id', $room->room_type_id)
        ->where('id', '!=', $room->id)
        ->take(3)
        ->get();

    return view('frontend.room-detail', compact('room', 'relatedRooms'));
}
```

---

# Edge Cases

- `id` kamar tidak ditemukan di database: `findOrFail($id)` otomatis mengembalikan halaman 404.
- Kamar berstatus `Terisi`: halaman detail masih bisa dibuka untuk melihat informasi, namun saat melakukan booking di `/booking` daftar dropdown hanya menampilkan kamar berstatus `Tersedia`.
- Kamar tidak memiliki baris di `room_images`: ditangani oleh fallback gambar di `Room::getPrimaryImageUrlAttribute()`.

# Testing

- [x] Detail kamar menampilkan seluruh foto, fasilitas, dan spesifikasi kamar
- [x] Estimasi harga berubah otomatis sesuai jumlah malam (`price_per_night × nights + 10%`)
- [x] Klik Booking mengirim query parameter ke halaman `/booking`
- [x] Mengakses `/kamar/9999` menghasilkan 404 Not Found

# Deployment

- [x] Pastikan symbolic link storage aktif (`php artisan storage:link`) jika menggunakan gambar upload lokal di `room_images`
- **Rollback:** Kembalikan method `roomDetail()` pada `HomeController.php` dan `resources/views/frontend/room-detail.blade.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi halaman detail kamar dan panel estimasi harga
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
