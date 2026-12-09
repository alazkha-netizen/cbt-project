# Daftar Kamar & Pencarian / Filter

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Pengguna yang sudah login dapat menjelajahi seluruh kamar hotel, mencari kamar berdasarkan nama atau nomor kamar, serta memfilter berdasarkan kategori tipe dan status ketersediaan.
Referensi: [tugasCBT_hotel_smkwikrama.docx](../../../../../tugasCBT_hotel_smkwikrama.docx) (bagian 7.2)

# Acceptance Criteria

- [x] Hanya pengguna terautentikasi yang dapat mengakses `/kamar` (dilindungi middleware `login.booking`)
- [x] Pencarian berdasarkan `name` atau `room_number` berfungsi
- [x] Filter berdasarkan tipe kamar (`Semua`, `Standard`, `Deluxe`, `Family`, `Suite`, atau tipe dinamis dari `room_types`) berfungsi
- [x] Filter berdasarkan status (`Semua`, `Tersedia`, `Terisi`) berfungsi
- [x] Daftar kamar diurutkan berdasarkan `room_number` dan menampilkan tombol menuju detail kamar

Out of scope: Pagination daftar kamar di sisi frontend, filter berdasarkan rentang harga atau ketersediaan tanggal check-in/check-out secara real-time

---

# Table

- **Table name:** `rooms`, `room_types`, `room_images`, `facilities`, `room_facilities`
- **Model:** `App\Models\Room`, `App\Models\RoomType`
- **Migration:** `2026_11_24_000002_create_rooms_table.php` (dan relasi `room_types`, `room_images`, `facilities`)
- **Relasi:**
  - `Room` `belongsTo` `RoomType`
  - `Room` `hasMany` `RoomImage`
  - `Room` `belongsToMany` `Facility`
- **Kolom (`rooms`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `room_type_id` | `bigint unsigned` | No | - | FK ke `room_types.id` (`cascade`) |
| `room_number` | `varchar(20)` | No | - | Nomor kamar unik (mis. `#101`) |
| `name` | `varchar(255)` | No | - | Nama kamar |
| `description` | `text` | Yes | `null` | Deskripsi kamar |
| `floor` | `int` | No | `1` | Nomor lantai |
| `capacity` | `int` | No | `2` | Kapasitas maksimal tamu |
| `size_m2` | `decimal(6,2)` | No | `20.00` | Luas kamar dalam m² |
| `price_per_night` | `decimal(12,2)` | No | `0.00` | Harga per malam |
| `status` | `enum('Tersedia','Terisi')` | No | `'Tersedia'` | Status ketersediaan kamar |

# Controller & Route

- **Controller:** `App\Http\Controllers\HomeController@rooms`

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `login.booking` | `rooms` | `GET` | `/kamar` |

- **Query Parameters:**
  - `search`: `nullable`, string (pencarian `LIKE` pada `name` dan `room_number`)
  - `type`: `nullable`, string (nama `room_types.name`, diabaikan jika bernilai `'Semua'`)
  - `status`: `nullable`, string (`'Tersedia'` atau `'Terisi'`, diabaikan jika bernilai `'Semua'`)
- **Hak akses:** Wajib login (`RequireLoginForBooking`); guest diarahkan ke `/login`

# View (Blade)

- **File:** `resources/views/frontend/rooms.blade.php`
- **Komponen:** Form pencarian kata kunci, chip/link filter `type` dan `status` yang mempertahankan parameter query lain (`array_merge(request()->query(), ...)`), grid card kamar (nomor kamar, badge status, nama, tipe, kapasitas, luas, fasilitas, harga per malam), serta state kosong dengan tombol reset filter

# Flow

1. User membuka `/kamar` (atau mengirim form filter dari Home / halaman Kamar).
2. Middleware `RequireLoginForBooking` memastikan `Auth::check()` bernilai true.
3. `HomeController@rooms` membaca query `search`, `type`, dan `status`, lalu menyusun query `Room::with(['roomType', 'images', 'facilities'])`.
4. Data hasil query diurutkan menurut `room_number` dan dikirim bersama daftar `RoomType` ke `frontend.rooms`.
5. User melihat hasil filter atau menekan kartu kamar untuk membuka halaman detail kamar.

# Code

`routes/web.php`
```php
Route::middleware(['login.booking'])->group(function () {
    Route::get('/kamar', [HomeController::class, 'rooms'])->name('rooms');
    Route::get('/kamar/{id}', [HomeController::class, 'roomDetail'])->name('rooms.detail');
    // ...
});
```

`app/Http/Controllers/HomeController.php`
```php
public function rooms(Request $request)
{
    $search = $request->query('search');
    $type = $request->query('type');
    $status = $request->query('status');

    $query = Room::with(['roomType', 'images', 'facilities']);

    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('room_number', 'like', "%{$search}%");
        });
    }

    if (!empty($type) && $type !== 'Semua') {
        $query->whereHas('roomType', function ($q) use ($type) {
            $q->where('name', $type);
        });
    }

    if (!empty($status) && $status !== 'Semua') {
        $query->where('status', $status);
    }

    $rooms = $query->orderBy('room_number')->get();
    $roomTypes = RoomType::all();

    return view('frontend.rooms', compact('rooms', 'roomTypes', 'search', 'type', 'status'));
}
```

---

# Edge Cases

- Kombinasi filter tidak menemukan kamar: view menampilkan pesan kosong beserta tautan reset ke `route('rooms')`.
- Guest mengakses URL `/kamar?type=Deluxe` langsung: diarahkan ke `/login` oleh `RequireLoginForBooking`.
- Pencarian menggunakan karakter spesial SQL (`%`, `_`): aman dari SQL injection karena memakai parameter binding Eloquent, namun wildcard `like` tidak di-escape secara khusus.

# Testing

- [x] Guest mengakses `/kamar` diarahkan ke `/login`
- [x] Pencarian nama kamar dan nomor kamar menampilkan hasil sesuai
- [x] Filter tipe dan status dapat dikombinasikan
- [x] Reset filter mengembalikan seluruh daftar kamar

# Deployment

- [x] Pastikan data kamar, tipe kamar, gambar, dan fasilitas tersedia di database
- **Rollback:** Kembalikan method `rooms()` pada `HomeController.php` dan `resources/views/frontend/rooms.blade.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi halaman daftar kamar dan filter `search`, `type`, `status` dengan proteksi `login.booking`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
