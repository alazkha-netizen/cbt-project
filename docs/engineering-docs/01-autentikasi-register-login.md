# Autentikasi (Register, Login, Logout & Middleware)

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Pengguna dapat mendaftar akun baru, masuk (login) dengan pemisahan peran (`admin` dan `user`), serta keluar (logout) sehingga halaman pemesanan kamar, dashboard tamu, dan panel admin terlindungi oleh autentikasi dan otorisasi.
Referensi: [tugasCBT_hotel_smkwikrama.docx](../../../../../tugasCBT_hotel_smkwikrama.docx) (bagian 7.6 & 7.7), [Flowchart_Wikrama_Hotel.png](../../../../../Flowchart_Wikrama_Hotel.png)

# Acceptance Criteria

- [x] Pengunjung dapat mendaftar akun baru (`name`, `email`, `phone`, `password`, `password_confirmation`, persetujuan `terms`) dengan role default `user`
- [x] Pengguna dapat login menggunakan `email` dan `password` dengan opsi *remember me*
- [x] Redirect otomatis setelah login: `admin` diarahkan ke `admin.dashboard`, sedangkan `user` diarahkan ke `dashboard`
- [x] Pengguna yang belum login ditolak dari route kamar/booking (`login.booking`), user dashboard (`auth`), dan admin panel (`auth`, `admin`)
- [x] Logout menghapus autentikasi sesi dan me-regenerate CSRF token

Out of scope: Reset password via email (*forgot password* / verifikasi email), login OAuth (Google/GitHub)

---

# Table

- **Table name:** `users`, `sessions`, `password_reset_tokens`
- **Model:** `App\Models\User`
- **Migration:** `database/migrations/0001_01_01_000000_create_users_table.php`
- **Relasi:** `User` `hasMany` `App\Models\Booking`
- **Kolom (`users`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `name` | `varchar(255)` | No | - | Nama lengkap pengguna |
| `email` | `varchar(255)` | No | - | Email unik untuk login |
| `phone` | `varchar(20)` | Yes | `null` | Nomor HP pengguna |
| `profile_photo` | `varchar(255)` | Yes | `null` | Path foto profil di disk `public` |
| `role` | `enum('admin','user')` | No | `'user'` | Hak akses akun |
| `email_verified_at` | `timestamp` | Yes | `null` | Waktu verifikasi email |
| `password` | `varchar(255)` | No | - | Hash password (`Hash::make` / cast `hashed`) |
| `remember_token` | `varchar(100)` | Yes | `null` | Token remember me |
| `created_at` / `updated_at` | `timestamp` | Yes | `null` | Timestamp otomatis |

# Controller & Route

- **Controller:** `App\Http\Controllers\AuthController` (`showLogin`, `login`, `showRegister`, `register`, `logout`)
- **Middleware:** `App\Http\Middleware\AdminMiddleware` (`admin`), `App\Http\Middleware\UserMiddleware` (`user`), `App\Http\Middleware\RequireLoginForBooking` (`login.booking`) terdaftar di `bootstrap/app.php`

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web` | `login` | `GET` | `/login` |
| `web` | - | `POST` | `/login` |
| `web` | `register` | `GET` | `/register` |
| `web` | - | `POST` | `/register` |
| `web` | `logout` | `POST` | `/logout` |

- **Validasi (`login`):**
  - `email`: `required`, `email`
  - `password`: `required`
- **Validasi (`register`):**
  - `name`: `required`, `string`, `max:255`
  - `email`: `required`, `string`, `email`, `max:255`, `unique:users,email`
  - `phone`: `required`, `string`, `max:20`
  - `password`: `required`, `string`, `min:8`, `confirmed`
  - `terms`: `accepted`
- **Hak akses:** Halaman `/login` dan `/register` terbuka untuk guest (pengguna yang sudah login otomatis di-redirect ke dashboard sesuai role). `AdminMiddleware` menolak user non-admin dan mengarahkan ke `dashboard`. `RequireLoginForBooking` mengarahkan guest ke `login`.

# View (Blade)

- **File:**
  - `resources/views/auth/login.blade.php`
  - `resources/views/auth/register.blade.php`
- **Komponen:**
  - Form login (`email`, `password`, checkbox `remember`, error feedback, link ke `register` & `home`)
  - Form registrasi (`name`, `email`, `phone`, `password`, `password_confirmation`, checkbox `terms`, error feedback, link ke `login` & `home`)

# Flow

1. Pengunjung membuka `/register` dan mengisi data diri beserta persetujuan syarat & ketentuan.
2. `AuthController@register` memvalidasi input, men-hash password, membuat record `User` dengan `role = 'user'`, langsung memanggil `Auth::login($user)`, lalu redirect ke `dashboard`.
3. Untuk akun lama, pengguna membuka `/login`, mengisi email dan password, lalu submit ke `POST /login`.
4. `AuthController@login` memverifikasi kredensial dengan `Auth::attempt($credentials, $remember)` dan me-regenerate session ID.
5. Jika berhasil, user dengan `isAdmin() === true` diarahkan ke `admin.dashboard`; selain itu diarahkan ke `dashboard`.
6. Saat user menekan tombol keluar (`POST /logout`), sesi dihapus (`invalidate` + `regenerateToken`) dan user diarahkan ke `home`.

# Code

`routes/web.php`
```php
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
```

`bootstrap/app.php`
```php
$middleware->alias([
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'user' => \App\Http\Middleware\UserMiddleware::class,
    'login.booking' => \App\Http\Middleware\RequireLoginForBooking::class,
]);
```

`app/Http/Controllers/AuthController.php`
```php
if (Auth::attempt($credentials, $remember)) {
    $request->session()->regenerate();

    if (Auth::user()->isAdmin()) {
        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang kembali, Admin ' . Auth::user()->name . '!');
    }

    return redirect()->intended(route('dashboard'))
        ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
}
```

---

# Edge Cases

- Pengguna yang sudah login mengakses `/login` atau `/register`: langsung diarahkan ke dashboard agar tidak terjadi login ganda.
- User biasa (`role = 'user'`) mencoba mengakses route `/admin/*`: dicegat `AdminMiddleware` dan diarahkan ke `dashboard` dengan flash message error.
- Guest mencoba langsung mengakses `/kamar` atau `/booking`: dicegat `RequireLoginForBooking` dan diarahkan ke `login` dengan pesan error.
- Email duplikat saat registrasi: ditolak oleh validasi `unique:users,email` dengan pesan bahasa Indonesia.

# Testing

- [x] Register akun baru berhasil dan otomatis login sebagai `user`
- [x] Register dengan email duplikat atau password < 8 karakter ditolak validasi
- [x] Login akun `admin@wikrama.sch.id` diarahkan ke `/admin/dashboard`
- [x] Login akun role `user` diarahkan ke `/dashboard`
- [x] User non-admin yang mengakses `/admin/dashboard` diarahkan keluar ke `/dashboard`
- [x] Logout menghapus session dan mencegah akses ulang ke halaman terproteksi

# Deployment

- [x] Pastikan tabel `users` dan `sessions` termigrasi (`php artisan migrate`)
- [x] Pastikan akun admin awal tersedia di tabel `users` (`role = 'admin'`)
- [x] Jalankan `php artisan optimize:clear` setelah perubahan route/middleware
- **Rollback:** `php artisan migrate:rollback`, kembalikan `routes/web.php` dan `bootstrap/app.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AuthController`, `User` model, `AdminMiddleware`, `UserMiddleware`, dan `RequireLoginForBooking`
- `2026-11-26`: Penambahan kolom `profile_photo` pada tabel `users`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai (verifikasi manual alur auth)
- [x] Dokumen ini diperbarui
