# Form Pemesanan Kamar & Booking Berhasil

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Pengguna yang sudah login dapat mengisi data tamu dan detail reservasi pada Form Pemesanan Kamar, mendapatkan perhitungan total biaya secara otomatis (termasuk pajak & layanan 10%), serta menerima kode booking unik `WH-YYYY-NNNN` pada halaman Booking Berhasil.
Referensi: [tugasCBT_hotel_smkwikrama.docx](../../../../../tugasCBT_hotel_smkwikrama.docx) (bagian 7.4 & 7.5), [Flowchart_Wikrama_Hotel.png](../../../../../Flowchart_Wikrama_Hotel.png)

# Acceptance Criteria

- [x] Form booking otomatis mengisi `guest_name` dan `guest_phone` dari akun yang sedang login serta menerima pre-fill `room_id`, `check_in`, `check_out`, `guest_count` dari query URL
- [x] Ringkasan pemesanan di sisi kanan menghitung `nights`, `subtotal`, `tax_service` (10%), dan `total_payment` secara real-time di frontend dan dihitung ulang secara otoritatif di backend
- [x] Sistem memvalidasi tanggal (`check_in >= today`, `check_out > check_in`) dan menghasilkan `booking_code` unik berformat `WH-YYYY-NNNN`
- [x] Data tersimpan ke tabel `bookings` dengan status default `Pending` dan `user_id` milik user yang login
- [x] Setelah submit sukses, user diarahkan ke `/booking-sukses/{code}` yang menampilkan ringkasan reservasi lengkap

Out of scope: Integrasi payment gateway online, pengiriman email notifikasi konfirmasi otomatis lewat queue/SMTP, validasi overlap tanggal booking kamar yang sama

---

# Table

- **Table name:** `bookings` (relasi ke `rooms`, `users`)
- **Model:** `App\Models\Booking`
- **Migration:** `database/migrations/2026_11_24_000006_create_bookings_table.php`
- **Relasi:**
  - `Booking` `belongsTo` `App\Models\User`
  - `Booking` `belongsTo` `App\Models\Room`
- **Kolom (`bookings`):**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint unsigned` | No | Auto increment | Primary key |
| `booking_code` | `varchar(20)` | No | - | Kode booking unik (`WH-YYYY-NNNN`) |
| `user_id` | `bigint unsigned` | Yes | `null` | FK ke `users.id` (`onDelete('set null')`) |
| `room_id` | `bigint unsigned` | No | - | FK ke `rooms.id` (`onDelete('cascade')`) |
| `guest_name` | `varchar(255)` | No | - | Nama tamu |
| `guest_phone` | `varchar(20)` | No | - | Nomor HP tamu |
| `guest_count` | `int` | No | `1` | Jumlah tamu |
| `check_in` | `date` | No | - | Tanggal check-in |
| `check_out` | `date` | No | - | Tanggal check-out |
| `nights` | `int` | No | `1` | Jumlah malam menginap |
| `subtotal` | `decimal(12,2)` | No | `0.00` | `price_per_night × nights` |
| `tax_service` | `decimal(12,2)` | No | `0.00` | `10%` dari `subtotal` |
| `total_payment` | `decimal(12,2)` | No | `0.00` | `subtotal + tax_service` |
| `notes` | `text` | Yes | `null` | Catatan permintaan khusus tamu |
| `status` | `enum('Pending','Confirmed','Cancelled','Completed')` | No | `'Pending'` | Status reservasi |

# Controller & Route

- **Controller:** `App\Http\Controllers\BookingController` (`create`, `store`, `success`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `login.booking` | `booking.create` | `GET` | `/booking` |
| `web`, `login.booking` | `booking.store` | `POST` | `/booking` |
| `web`, `login.booking` | `booking.success` | `GET` | `/booking-sukses/{code}` |

- **Validasi (`store`):**
  - `guest_name`: `required`, `string`, `max:255`
  - `guest_phone`: `required`, `string`, `max:20`
  - `guest_count`: `required`, `integer`, `min:1`
  - `room_id`: `required`, `exists:rooms,id`
  - `check_in`: `required`, `date`, `after_or_equal:today`
  - `check_out`: `required`, `date`, `after:check_in`
  - `notes`: `nullable`, `string`, `max:1000`
- **Hak akses:** Wajib login (`RequireLoginForBooking`)

# View (Blade)

- **File:**
  - `resources/views/frontend/booking-form.blade.php`
  - `resources/views/frontend/booking-success.blade.php`
- **Komponen:**
  - Stepper 3 tahap (`Data Tamu` → `Detail Booking` → `Konfirmasi`), input data tamu & kamar, panel Ringkasan Pemesanan dinamis di sisi kanan (`booking-form.blade.php`)
  - Kartu konfirmasi nomor booking dan rincian pembayaran dengan tombol menuju `dashboard` dan `home` (`booking-success.blade.php`)

# Flow

1. User membuka `/booking` (baik dari navbar/Home maupun dari Detail Kamar dengan query parameter).
2. `BookingController@create` memuat daftar kamar berstatus `Tersedia` dan data user saat ini untuk mengisi form awal.
3. User melengkapi Data Tamu, memilih kamar & tanggal menginap, meninjau Ringkasan Pemesanan, lalu submit ke `POST /booking`.
4. `BookingController@store` memvalidasi input, menghitung ulang `nights`, `subtotal`, `tax_service` (`10%`), dan `total_payment` di server, lalu menghasilkan `booking_code` unik `WH-YYYY-NNNN`.
5. Record `Booking` disimpan dengan `status = 'Pending'` dan user diarahkan ke `route('booking.success', $booking->booking_code)`.

# Code

`routes/web.php`
```php
Route::middleware(['login.booking'])->group(function () {
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking-sukses/{code}', [BookingController::class, 'success'])->name('booking.success');
});
```

`app/Http/Controllers/BookingController.php`
```php
$checkIn = Carbon::parse($validated['check_in']);
$checkOut = Carbon::parse($validated['check_out']);
$nights = max(1, $checkIn->diffInDays($checkOut));

$subtotal = $room->price_per_night * $nights;
$taxService = $subtotal * 0.10;
$totalPayment = $subtotal + $taxService;

do {
    $randomNum = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $bookingCode = "WH-" . date('Y') . "-{$randomNum}";
} while (Booking::where('booking_code', $bookingCode)->exists());
```

---

# Edge Cases

- Benturan kode booking acak `WH-YYYY-NNNN`: dicegah oleh loop `while (Booking::where('booking_code', $bookingCode)->exists())`.
- Manipulasi harga di sisi klien: tidak berpengaruh karena `subtotal`, `tax_service`, dan `total_payment` dihitung ulang di server berdasarkan `Room::price_per_night`.
- Tanggal `check_out` sama atau lebih kecil dari `check_in`: ditolak oleh rule `after:check_in`.
- Catatan pengembangan lanjutan: `BookingController@store` belum memeriksa apakah `room_id` berstatus `Tersedia` atau bentrok dengan jadwal booking lain yang berstatus `Confirmed`, serta `success($bookingCode)` belum membatasi kepemilikan `user_id` pada URL `/booking-sukses/{code}`.

# Testing

- [x] Submit booking valid membuat record baru dengan status `Pending` dan mengarahkan ke `/booking-sukses/{code}`
- [x] Perhitungan `subtotal`, `tax_service` (10%), dan `total_payment` akurat sesuai jumlah malam
- [x] Tanggal `check_in` kemarin atau `check_out <= check_in` ditolak validasi
- [x] Guest yang mengakses `/booking` diarahkan ke `/login`

# Deployment

- [x] Pastikan tabel `bookings` termigrasi (`php artisan migrate`)
- **Rollback:** `php artisan migrate:rollback --step=1`, kembalikan `BookingController.php` dan view terkait

# Changelog & Catatan

- `2026-11-24`: Implementasi `BookingController`, tabel `bookings`, serta view `booking-form` dan `booking-success`
- `2026-11-25`: Verifikasi transaksi booking nyata (`WH-2026-1419`, `WH-2026-2476`, `WH-2026-4593`) pada database
- `2026-12-08`: Penyusunan Engineering Docs dan pencatatan rekomendasi validasi overlap/status kamar di Edge Cases

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
