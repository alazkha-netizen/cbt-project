# Dashboard Tamu, Pembatalan Booking & Profil

> **Status:** In progress  
> **Priority:** High  
> **Progress:** 85%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-12-08  

---

# Objective

Pengguna yang login dapat memantau statistik dan riwayat pemesanan miliknya, membatalkan booking yang masih berstatus `Pending`, serta memperbarui data profil (`name`, `phone`, dan `profile_photo`).
Referensi: `routes/web.php`, `UserDashboardController.php`, `ProfileController.php`

# Acceptance Criteria

- [x] Dashboard tamu menampilkan ringkasan jumlah booking (`total`, `pending`, `confirmed`, `completed`) dan riwayat reservasi milik user yang login
- [x] User hanya dapat membatalkan booking miliknya sendiri jika statusnya masih `Pending` (diubah menjadi `Cancelled`)
- [x] User dapat memperbarui `name` dan `phone` melalui form edit profil di dashboard
- [x] User dapat mengunggah/mengganti `profile_photo` (`jpg, jpeg, png, webp`, maks 2 MB) dan foto lama dihapus dari disk `public`
- [ ] Tautan `route('profile.index')` (`GET /profil/foto`) memiliki file Blade `resources/views/profile/index.blade.php` yang valid (saat ini file view tersebut belum ada sehingga klik link di navbar akan memicu `View [profile.index] not found`)

Out of scope: Perubahan email/password dari halaman dashboard, riwayat notifikasi email

---

# Table

- **Table name:** `users`, `bookings`
- **Model:** `App\Models\User`, `App\Models\Booking`
- **Migration:**
  - `0001_01_01_000000_create_users_table.php` (memuat `profile_photo`)
  - `2026_11_24_000006_create_bookings_table.php`
- **Relasi:** `User` `hasMany` `Booking`; `Booking` `belongsTo` `Room` & `RoomType`
- **Kolom terkait pada `users`:**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `name` | `varchar(255)` | No | - | Nama lengkap pengguna |
| `phone` | `varchar(20)` | Yes | `null` | Nomor HP pengguna |
| `profile_photo` | `varchar(255)` | Yes | `null` | Path file pada `storage/app/public/profile-photos` |

# Controller & Route

- **Controller:**
  - `App\Http\Controllers\UserDashboardController` (`index`, `cancelBooking`, `updateProfile`)
  - `App\Http\Controllers\ProfileController` (`index`, `update`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth` | `dashboard` | `GET` | `/dashboard` |
| `web`, `auth` | `user.booking.cancel` | `POST` | `/booking/{id}/cancel` |
| `web`, `auth` | `user.profile.update` | `PUT` | `/profil` |
| `web`, `auth` | `profile.index` | `GET` | `/profil/foto` |
| `web`, `auth` | `profile.update` | `POST` | `/profil/foto` |

- **Validasi (`updateProfile`):**
  - `name`: `required`, `string`, `max:255`
  - `phone`: `required`, `string`, `max:20`
- **Validasi (`ProfileController@update`):**
  - `profile_photo`: `required`, `image`, `mimes:jpg,jpeg,png,webp`, `max:2048`
- **Hak akses:** Wajib terautentikasi (`auth`). Pada `cancelBooking`, query memfilter `where('user_id', Auth::id())` agar user tidak bisa membatalkan booking milik user lain.

# View (Blade)

- **File:**
  - `resources/views/user/dashboard.blade.php`
  - `resources/views/components/navbar.blade.php` (berisi tautan ke `route('profile.index')`)
  - *(TODO)* `resources/views/profile/index.blade.php` (belum dibuat)
- **Komponen (`user/dashboard.blade.php`):** 4 kartu statistik booking, kartu profil + preview avatar + form upload foto (`profile.update`), form edit nama & nomor HP (`user.profile.update`), serta tabel/daftar riwayat booking dengan tombol batal untuk status `Pending`

# Flow

1. User membuka `/dashboard`; `UserDashboardController@index` mengambil daftar booking milik `Auth::user()` diurutkan terbaru dan menghitung statistik status.
2. Untuk membatalkan pesanan, user menekan tombol batal (`POST /booking/{id}/cancel`). Controller memverifikasi kepemilikan (`user_id = Auth::id()`) dan memastikan status masih `Pending` sebelum mengubahnya ke `Cancelled`.
3. Untuk memperbarui profil teks, user mengirim form `PUT /profil` ke `updateProfile`.
4. Untuk mengganti foto profil, user memilih file gambar di dashboard dan submit ke `POST /profil/foto`; foto lama dihapus dari `Storage::disk('public')` dan foto baru disimpan ke folder `profile-photos`.

# Code

`routes/web.php`
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/booking/{id}/cancel', [UserDashboardController::class, 'cancelBooking'])->name('user.booking.cancel');
    Route::put('/profil', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');

    Route::get('/profil/foto', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profil/foto', [ProfileController::class, 'update'])->name('profile.update');
});
```

`app/Http/Controllers/UserDashboardController.php`
```php
public function cancelBooking($id)
{
    $booking = Booking::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    if ($booking->status === 'Pending') {
        $booking->update(['status' => 'Cancelled']);
        return back()->with('success', 'Booking ' . $booking->booking_code . ' berhasil dibatalkan.');
    }

    return back()->with('error', 'Hanya booking berstatus Pending yang dapat dibatalkan secara mandiri.');
}
```

---

# Edge Cases

- **Gap aktif yang ditemukan saat audit:** `components/navbar.blade.php` menautkan ke `route('profile.index')` dan `ProfileController@index` merender `view('profile.index')`, namun file `resources/views/profile/index.blade.php` belum ada di repository. Perlu dibuatkan view-nya atau diarahkan ke `route('dashboard')`.
- User mencoba membatalkan booking milik user lain melalui URL `/booking/{id}/cancel`: ditolak dengan `404` oleh `where('user_id', Auth::id())->firstOrFail()`.
- User mencoba membatalkan booking berstatus `Confirmed` atau `Completed`: ditolak dan dikembalikan dengan flash error.
- Upload file non-gambar atau ukuran > 2 MB: ditolak oleh validasi `mimes` & `max:2048`.

# Testing

- [x] Statistik dan riwayat booking hanya menampilkan data user yang sedang login
- [x] Pembatalan booking `Pending` berhasil mengubah status ke `Cancelled`
- [x] Pembatalan booking milik user lain atau status non-`Pending` ditolak
- [x] Upload foto profil menyimpan file ke `storage/app/public/profile-photos` dan tampil di dashboard
- [ ] Akses ke `/profil/foto` berjalan tanpa error `View [profile.index] not found`

# Deployment

- [x] Jalankan `php artisan storage:link` agar foto profil di disk `public` dapat diakses lewat `/storage/profile-photos/...`
- [ ] Tambahkan `resources/views/profile/index.blade.php` atau sesuaikan tautan `profile.index` di navbar sebelum status dipindah ke `Done`
- **Rollback:** Kembalikan `UserDashboardController.php`, `ProfileController.php`, dan `user/dashboard.blade.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi `UserDashboardController` dan `user/dashboard.blade.php`
- `2026-11-26`: Penambahan `ProfileController` dan fitur upload `profile_photo` (perbaikan duplikasi migration `profile_photo`)
- `2026-12-08`: Status ditandai `In progress` (85%) karena ditemukan `resources/views/profile/index.blade.php` belum tersedia untuk route `profile.index`

# Definition of Done

- [x] Fungsionalitas dashboard, pembatalan booking, update profil, dan upload foto di dashboard berjalan
- [ ] Semua acceptance criteria terpenuhi (termasuk view `profile.index`)
- [ ] Testing selesai untuk seluruh endpoint
- [x] Dokumen ini diperbarui
