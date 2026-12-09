# Admin Daftar Pengguna (Users)

> **Status:** Done  
> **Priority:** Low  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Administrator dapat melihat seluruh akun pengguna terdaftar (`admin` dan `user`) beserta jumlah riwayat booking masing-masing, lengkap dengan fitur pencarian dan filter berdasarkan role.
Referensi: `AdminUserController.php`, `routes/web.php`

# Acceptance Criteria

- [x] Admin dapat melihat daftar pengguna dengan pagination (`paginate(15)`) diurutkan berdasarkan `id` terbaru (`desc`)
- [x] Setiap baris pengguna menampilkan jumlah booking (`withCount('bookings')`)
- [x] Filter berdasarkan `role` (`Semua`, `admin`, `user`) berfungsi
- [x] Pencarian berdasarkan `name`, `email`, atau `phone` berfungsi

Out of scope: Tambah/edit/hapus akun pengguna atau ubah role pengguna dari panel admin

---

# Table

- **Table name:** `users`, `bookings`
- **Model:** `App\Models\User`
- **Migration:** `0001_01_01_000000_create_users_table.php`
- **Relasi:** `User` `hasMany` `App\Models\Booking`
- **Kolom yang ditampilkan:** `id`, `name`, `email`, `phone`, `role`, `profile_photo`, `created_at`, serta agregasi `bookings_count`

# Controller & Route

- **Controller:** `App\Http\Controllers\AdminUserController@index`

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth`, `admin` | `admin.users.index` | `GET` | `/admin/users` |

- **Query Parameters:**
  - `role`: `nullable`, string (`admin` / `user`, diabaikan bila `'Semua'`)
  - `search`: `nullable`, string (pencarian `LIKE` pada `name`, `email`, `phone`)
- **Hak akses:** Hanya `admin` (`auth`, `admin`)

# View (Blade)

- **File:** `resources/views/admin/users/index.blade.php`
- **Komponen:** Form filter `role` & input `search` dengan tombol reset, tabel data pengguna beserta badge role dan total booking, serta pagination links

# Flow

1. Admin membuka `/admin/users`.
2. Middleware `auth` dan `admin` memastikan hanya administrator yang dapat mengakses halaman.
3. `AdminUserController@index` menjalankan query `User::withCount('bookings')`, menerapkan filter `role` dan `search` bila ada, lalu memaginasi 15 data per halaman.
4. Data pengguna dirender pada `admin.users.index`.

# Code

`routes/web.php`
```php
Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
```

`app/Http/Controllers/AdminUserController.php`
```php
public function index(Request $request)
{
    $role = $request->query('role');
    $search = $request->query('search');

    $query = User::withCount('bookings');

    if ($role && $role !== 'Semua') {
        $query->where('role', $role);
    }

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $users = $query->orderBy('id', 'desc')->paginate(15);

    return view('admin.users.index', compact('users', 'role', 'search'));
}
```

---

# Edge Cases

- Pencarian tidak menemukan user: tabel menampilkan state kosong tanpa error dengan tautan reset filter ke `route('admin.users.index')`.
- Kolom `phone` bernilai `null`: tampilan tetap aman tanpa error.

# Testing

- [x] Admin dapat melihat daftar seluruh user beserta `bookings_count`
- [x] Filter role `admin` dan `user` serta pencarian `name`/`email`/`phone` berfungsi
- [x] User non-admin ditolak oleh middleware `admin`

# Deployment

- [x] Tidak memerlukan migration tambahan
- **Rollback:** Kembalikan `AdminUserController.php` dan `resources/views/admin/users/index.blade.php`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AdminUserController@index` dan view `admin/users/index.blade.php`
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
