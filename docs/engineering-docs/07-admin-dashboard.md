# Admin Dashboard & Statistik Hotel

> **Status:** Done  
> **Priority:** Medium  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Administrator dapat memantau ringkasan operasional hotel secara menyeluruh (jumlah kamar tersedia/terisi, total kategori, total booking, total pendapatan, jumlah tamu terdaftar, serta daftar booking terbaru dan kamar) dalam satu halaman dashboard.
Referensi: [Flowchart_Wikrama_Hotel.png](../../../../../Flowchart_Wikrama_Hotel.png), `AdminDashboardController.php`

# Acceptance Criteria

- [x] Hanya user dengan role `admin` yang dapat mengakses `/admin/dashboard`
- [x] Dashboard menampilkan metrik: `totalRooms`, `availableRooms`, `occupiedRooms`, `totalRoomTypes`, `totalBookings`, `pendingBookings`, `confirmedBookings`, `totalRevenue`, `totalUsers`
- [x] `totalRevenue` hanya menghitung booking dengan status `Confirmed` atau `Completed`
- [x] Menampilkan maksimal 6 `recentBookings` terbaru dan maksimal 8 `rooms` beserta tautan aksi cepat ke manajemen kategori, kamar, dan booking

Out of scope: Grafik tren pendapatan bulanan (chart JS), filter periode tanggal di dashboard admin

---

# Table

- **Table name:** `rooms`, `room_types`, `bookings`, `users` (hanya operasi baca/agregasi)
- **Model:** `App\Models\Room`, `App\Models\RoomType`, `App\Models\Booking`, `App\Models\User`
- **Migration:** Tidak ada migration baru (menggunakan tabel inti)
- **Relasi:** `Booking` `belongsTo` `Room` & `User`; `Room` `belongsTo` `RoomType`
- **Kolom kunci agregasi:** `rooms.status`, `bookings.status`, `bookings.total_payment`, `users.role`

# Controller & Route

- **Controller:** `App\Http\Controllers\AdminDashboardController@index`

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth`, `admin` | `admin.dashboard` | `GET` | `/admin/dashboard` |

- **Validasi:** Tidak ada (hanya `GET` statistik)
- **Hak akses:** Wajib login (`auth`) dan ber-role `admin` (`AdminMiddleware`)

# View (Blade)

- **File:**
  - `resources/views/layouts/admin.blade.php`
  - `resources/views/admin/dashboard.blade.php`
- **Komponen:** Sidebar navigasi admin (`layouts/admin.blade.php`), kartu statistik metrik hotel & pendapatan, tombol shortcut ke `admin.room-types.index` dan `admin.rooms.create`, tabel `recentBookings` dengan link ke `admin.bookings.show`, serta ringkasan status kamar

# Flow

1. Admin login atau mengakses `/admin/dashboard`.
2. Middleware `auth` dan `admin` memvalidasi sesi dan `role === 'admin'`.
3. `AdminDashboardController@index` menjalankan query agregasi `count()` dan `sum('total_payment')`, serta mengambil 6 booking terbaru dan 8 kamar pertama.
4. Data dikirim ke `admin.dashboard` untuk ditampilkan.

# Code

`routes/web.php`
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // ...
});
```

`app/Http/Controllers/AdminDashboardController.php`
```php
$totalRevenue = Booking::whereIn('status', ['Confirmed', 'Completed'])->sum('total_payment');
$recentBookings = Booking::with(['room.roomType', 'user'])
    ->orderBy('created_at', 'desc')
    ->take(6)
    ->get();
```

---

# Edge Cases

- Database kosong (belum ada booking/kamar): query `count()` dan `sum()` mengembalikan `0`, tampilan tetap dirender normal tanpa division-by-zero.
- User biasa (`role = 'user'`) mencoba membuka `/admin/dashboard`: dialihkan oleh `AdminMiddleware` ke `dashboard` dengan pesan error.

# Testing

- [x] Admin dapat membuka `/admin/dashboard` dan melihat angka statistik sesuai isi database
- [x] `totalRevenue` tidak ikut menjumlahkan booking berstatus `Pending` atau `Cancelled`
- [x] User non-admin dan guest ditolak oleh middleware

# Deployment

- [x] Tidak memerlukan migration tambahan di luar tabel inti
- **Rollback:** Kembalikan `AdminDashboardController.php` dan `resources/views/admin/dashboard.blade.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AdminDashboardController` dan layout `layouts/admin.blade.php`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
