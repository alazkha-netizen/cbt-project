# Admin Kelola Booking & Update Status

> **Status:** Done  
> **Priority:** High  
> **Progress:** 100%  
> **Start Date:** 2026-11-24  
> **End Date:** 2026-11-25  

---

# Objective

Administrator dapat memantau seluruh daftar pemesanan tamu, melihat rincian tiap transaksi booking, memperbarui status reservasi (`Pending`, `Confirmed`, `Cancelled`, `Completed`), dan menghapus data booking bila diperlukan.
Referensi: [Flowchart_Wikrama_Hotel.png](../../../../../Flowchart_Wikrama_Hotel.png), `AdminBookingController.php`

# Acceptance Criteria

- [x] Admin dapat melihat daftar seluruh booking dengan pagination (`paginate(15)`) diurutkan terbaru
- [x] Pencarian berdasarkan `booking_code`, `guest_name`, `guest_phone` serta filter `status` berfungsi
- [x] Admin dapat membuka halaman detail booking (`/admin/bookings/{id}`) untuk melihat profil pemesan, detail kamar, dan rincian biaya
- [x] Admin dapat mengubah status booking ke `Pending`, `Confirmed`, `Cancelled`, atau `Completed` baik dari halaman index maupun halaman detail
- [x] Admin dapat menghapus data booking

Out of scope: Export laporan pesanan ke Excel/PDF, pengiriman notifikasi email otomatis saat status booking diubah

---

# Table

- **Table name:** `bookings` (relasi ke `rooms`, `room_types`, `users`)
- **Model:** `App\Models\Booking`
- **Migration:** `database/migrations/2026_11_24_000006_create_bookings_table.php`
- **Relasi:** `Booking` `belongsTo` `Room` (dan `Room` `belongsTo` `RoomType`), `Booking` `belongsTo` `User`
- **Kolom kunci (`bookings.status`):** `enum('Pending','Confirmed','Cancelled','Completed')`, default `'Pending'`, Not Null

# Controller & Route

- **Controller:** `App\Http\Controllers\AdminBookingController` (`index`, `show`, `updateStatus`, `destroy`)

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| `web`, `auth`, `admin` | `admin.bookings.index` | `GET` | `/admin/bookings` |
| `web`, `auth`, `admin` | `admin.bookings.show` | `GET` | `/admin/bookings/{id}` |
| `web`, `auth`, `admin` | `admin.bookings.update-status` | `PATCH` | `/admin/bookings/{id}/status` |
| `web`, `auth`, `admin` | `admin.bookings.destroy` | `DELETE` | `/admin/bookings/{id}` |

- **Validasi (`updateStatus`):**
  - `status`: `required`, `in:Pending,Confirmed,Cancelled,Completed`
- **Hak akses:** Hanya `admin` (`auth`, `admin`)

# View (Blade)

- **File:**
  - `resources/views/admin/bookings/index.blade.php`
  - `resources/views/admin/bookings/show.blade.php`
- **Komponen:** Form filter status & search (`index`), tabel daftar booking dengan dropdown/form ubah status inline + pagination (`index`), halaman detail rincian booking & form update status (`show`)

# Flow

1. Admin membuka `/admin/bookings` untuk melihat daftar seluruh pemesanan (15 data per halaman).
2. Admin dapat memfilter berdasarkan status atau mencari kode booking / nama tamu / nomor HP.
3. Admin membuka `/admin/bookings/{id}` untuk memeriksa detail pesanan secara lengkap.
4. Admin memilih status baru (`Pending`, `Confirmed`, `Cancelled`, atau `Completed`) dan mengirim `PATCH /admin/bookings/{id}/status`.
5. `AdminBookingController@updateStatus` memvalidasi nilai enum status, menyimpan pembaruan, dan mengembalikan halaman dengan flash message sukses.

# Code

`routes/web.php`
```php
Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
Route::patch('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
```

`app/Http/Controllers/AdminBookingController.php`
```php
public function updateStatus(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    $validated = $request->validate([
        'status' => ['required', 'in:Pending,Confirmed,Cancelled,Completed'],
    ]);

    $booking->update(['status' => $validated['status']]);

    return back()->with('success', 'Status booking ' . $booking->booking_code . ' berhasil diubah menjadi ' . $validated['status'] . '.');
}
```

---

# Edge Cases

- Status yang dikirim di luar daftar enum (`Pending`, `Confirmed`, `Cancelled`, `Completed`): ditolak oleh validasi `in:...`.
- Mengubah status booking ke `Confirmed` atau `Completed` tidak otomatis mengubah kolom `rooms.status` menjadi `Terisi` atau `Tersedia` (perubahan status fisik kamar dikelola terpisah melalui menu Kelola Kamar).
- Booking memiliki `user_id = null` (mis. jika akun user telah dihapus dengan `onDelete('set null')`): halaman tetap aman karena informasi tamu utama tersimpan pada `guest_name` dan `guest_phone`.

# Testing

- [x] Filter status dan pencarian `booking_code` / `guest_name` / `guest_phone` berfungsi
- [x] Pagination menampilkan maksimal 15 booking per halaman
- [x] Update status ke `Confirmed`, `Completed`, `Cancelled`, dan `Pending` tersimpan dan memengaruhi metrik `AdminDashboardController`
- [x] Status tidak valid ditolak validasi

# Deployment

- [x] Tidak ada kebutuhan konfigurasi tambahan di luar migrasi `bookings`
- **Rollback:** Kembalikan `AdminBookingController.php` dan view `admin/bookings/*`

# Changelog & Catatan

- `2026-11-24`: Implementasi `AdminBookingController` beserta halaman index & show
- `2026-11-25`: Verifikasi perubahan status booking nyata (`Completed`, `Confirmed`, `Cancelled`) pada database
- `2026-12-08`: Penyusunan Engineering Docs berdasarkan audit kode aktual

# Definition of Done

- [x] Sesuai acceptance criteria
- [x] Perubahan sudah masuk ke branch utama (`main`)
- [x] Testing selesai
- [x] Dokumen ini diperbarui
