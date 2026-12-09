# Halaman Publik (Home, Tentang Kami, Kontak)

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Pengunjung dapat melihat halaman utama (Home) beserta kategori kamar, kamar unggulan yang tersedia, fasilitas aktif, serta halaman informasi Tentang Kami dan Kontak sebelum masuk ke alur pemesanan.
Referensi: [tugasCBT_hotel_smkwikrama.docx](../../../../../tugasCBT_hotel_smkwikrama.docx) (bagian 7.1)

# Acceptance Criteria

- [x] Halaman Home (`/`) menampilkan hero section, CTA ke booking & daftar kamar, kategori kamar beserta jumlah kamar, maksimal 4 kamar unggulan berstatus `Tersedia`, dan maksimal 6 fasilitas aktif
- [x] Halaman Tentang Kami (`/tentang-kami`) dapat diakses publik tanpa login
- [x] Halaman Kontak (`/kontak`) dapat diakses publik beserta form kontak interaktif di sisi frontend
- [x] Navbar menampilkan tautan navigasi utama (`Home`, `Kamar`, `Tentang Kami`, `Kontak`) dan status akun

Out of scope: Pengiriman pesan kontak ke database/email backend (saat ini form kontak di `/kontak` hanya simulasi alert JavaScript di browser)

---

# Table

- **Table name:** `room_types`, `rooms`, `room_images`, `facilities`, `room_facilities`
- **Model:** `App\Models\RoomType`, `App\Models\Room`, `App\Models\RoomImage`, `App\Models\Facility`
- **Migration:**
  - `2026_11_24_000001_create_room_types_table.php`
  - `2026_11_24_000002_create_rooms_table.php`
  - `2026_11_24_000003_create_room_images_table.php`
  - `2026_11_24_000004_create_facilities_table.php`
  - `2026_11_24_000005_create_room_facilities_table.php`
- **Relasi:**
  - `RoomType` `hasMany` `Room`
  - `Room` `belongsTo` `RoomType`, `hasMany` `RoomImage`, `belongsToMany` `Facility` (via `room_facilities`)
- **Kolom utama yang dibaca (`facilities`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `name` | `varchar(100)` | No | - | Nama fasilitas |
| `description` | `text` | Yes | `null` | Deskripsi fasilitas |
| `icon` | `varchar(100)` | Yes | `null` | Kelas ikon FontAwesome (mis. `fa-wifi`) |
| `is_active` | `boolean` | No | `1` | Penanda fasilitas ditampilkan |

# Controller & Route

- **Controller:** `App\Http\Controllers\HomeController` (`index`, `about`, `contact`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web` | `home` | `GET` | `/` |
| `web` | `about` | `GET` | `/tentang-kami` |
| `web` | `contact` | `GET` | `/kontak` |

- **Validasi:** Tidak ada validasi backend (hanya `GET` publik)
- **Hak akses:** Publik (dapat diakses guest maupun user terautentikasi)

# View (Blade)

- **File:**
  - `resources/views/layouts/app.blade.php`
  - `resources/views/components/navbar.blade.php`
  - `resources/views/frontend/home.blade.php`
  - `resources/views/frontend/about.blade.php`
  - `resources/views/frontend/contact.blade.php`
- **Komponen:** Hero section + quick search form ke `rooms`, grid kategori kamar (`roomTypes`), grid kartu kamar unggulan (`featuredRooms`), daftar fasilitas (`facilities`), serta form kontak frontend pada `contact.blade.php`

# Flow

1. Pengunjung membuka `/`, `/tentang-kami`, atau `/kontak`.
2. Untuk `/`, `HomeController@index` mengambil seluruh `RoomType` (`withCount('rooms')`), 4 `Room` berstatus `Tersedia` beserta relasi `roomType`, `images`, dan `facilities`, serta 6 `Facility` dengan `is_active = true`.
3. Data dirender ke `frontend.home`.
4. Ketika pengunjung menekan CTA "Booking Sekarang" atau "Lihat Kamar" dalam keadaan belum login, middleware `login.booking` mengarahkan pengunjung ke `/login`.

# Code

`routes/web.php`
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
```

`app/Http/Controllers/HomeController.php`
```php
public function index()
{
    $roomTypes = RoomType::withCount('rooms')->get();
    $featuredRooms = Room::with(['roomType', 'images', 'facilities'])
        ->where('status', 'Tersedia')
        ->take(4)
        ->get();
    $facilities = Facility::where('is_active', true)->take(6)->get();

    return view('frontend.home', compact('roomTypes', 'featuredRooms', 'facilities'));
}
```

---

# Edge Cases

- Jika belum ada kamar berstatus `Tersedia`: `$featuredRooms` kosong, tampilan tidak error namun bagian kamar unggulan tidak menampilkan kartu kamar.
- Jika kamar belum memiliki gambar di `room_images`: accessor `getPrimaryImageUrlAttribute()` pada model `Room` menyediakan URL gambar fallback dari Unsplash.
- Form pada `/kontak` tidak mengirim data ke server (`onsubmit="event.preventDefault(); alert(...)"`); perlu dibuatkan endpoint backend jika suatu saat pesan kontak harus tersimpan.

# Testing

- [x] Halaman `/`, `/tentang-kami`, dan `/kontak` dapat diakses tanpa login (HTTP 200)
- [x] Jumlah kategori kamar dan maksimal 4 kamar tersedia tampil di Home
- [x] Klik kartu kategori mengarahkan ke daftar kamar terfilter (jika sudah login) atau ke login (jika guest)

# Deployment

- [x] Pastikan data seed `room_types`, `rooms`, `room_images`, dan `facilities` sudah terisi
- [x] Jalankan `npm run build` jika ada perubahan aset Tailwind/Vite
- **Rollback:** Kembalikan view `frontend/home.blade.php`, `about.blade.php`, `contact.blade.php`, atau `HomeController.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi halaman publik `Home`, `Tentang Kami`, dan `Kontak`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
