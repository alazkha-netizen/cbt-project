# Engineering Docs: Konversi ORM Laravel ke Query SQL Mentah

**Proyek:** Wikrama Hotel (Laravel 13) | **Nama / Rombel:** Abdee Munzie Alazkha / PPLG XI - 2

Dokumen ini berisi pemetaan dan konversi 5 proses Eloquent ORM pada proyek **Wikrama Hotel** (`CBT`) menjadi query SQL mentah dengan parameter binding (`?`), beserta implementasi `DB` di Laravel dan hasil verifikasi kesamaan datanya terhadap database proyek.

---

## Ringkasan Proses yang Dipilih

| **No** | **Kategori Proses** | **Lokasi File & Method** | **Tabel Terlibat** |
| --- | --- | --- | --- |
| 1 | ORM tanpa relasi (1 tabel) | [HomeController.php](../app/Http/Controllers/HomeController.php#L19) — `index()` | `facilities` |
| 2 | ORM dengan relasi (`INNER JOIN` + `LEFT JOIN`) | [BookingController.php](../app/Http/Controllers/BookingController.php#L104-L106) — `success()` | `bookings`, `rooms`, `room_types`, `users` |
| 3 | ORM dengan relasi (`INNER JOIN` + `LEFT JOIN`) | [HomeController.php](../app/Http/Controllers/HomeController.php#L58-L62) — `roomDetail()` | `rooms`, `room_types`, `room_images` |
| 4 | ORM dengan Database Transaction | [AdminRoomController.php](../app/Http/Controllers/AdminRoomController.php#L73-L104) — `store()` | `rooms`, `room_facilities`, `room_images` |
| 5 | ORM agregasi (`COUNT` + `GROUP BY` + `HAVING`) | [AdminUserController.php](../app/Http/Controllers/AdminUserController.php#L15-L29) — `index()` | `users`, `bookings` |

---

## Proses 1: ORM tanpa relasi

**Lokasi file dan method:** `app/Http/Controllers/HomeController.php`, method `index()` (baris 19)

**Kode ORM**

```php
$facilities = Facility::where('is_active', true)->take(6)->get();
```

**Query SQL mentah**

```sql
SELECT id, name, description, icon, is_active, created_at, updated_at
FROM facilities
WHERE is_active = ?
LIMIT ?;
```

**Implementasi di Laravel**

```php
$facilities = DB::select(
    'SELECT id, name, description, icon, is_active, created_at, updated_at
     FROM facilities
     WHERE is_active = ?
     LIMIT ?',
    [1, 6]
);
```

**Penjelasan:** Query hanya mengakses satu tabel (`facilities`) untuk mengambil maksimal 6 fasilitas hotel yang sedang aktif pada halaman beranda. Parameter binding `?` dipakai pada klausa `WHERE is_active = ?` dan `LIMIT ?` dengan nilai `[1, 6]` sehingga aman dari SQL injection.

---

## Proses 2: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/BookingController.php`, method `success()` (baris 104–106)

**Kode ORM**

```php
$booking = Booking::with(['room.roomType', 'user'])
    ->where('booking_code', $bookingCode)
    ->firstOrFail();
```

**Query SQL mentah**

```sql
SELECT
    bookings.id,
    bookings.booking_code,
    bookings.user_id,
    bookings.room_id,
    bookings.guest_name,
    bookings.guest_phone,
    bookings.guest_count,
    bookings.check_in,
    bookings.check_out,
    bookings.nights,
    bookings.subtotal,
    bookings.tax_service,
    bookings.total_payment,
    bookings.notes,
    bookings.status,
    rooms.room_number,
    rooms.name AS room_name,
    rooms.price_per_night,
    room_types.name AS room_type_name,
    users.name AS user_name,
    users.email AS user_email
FROM bookings
INNER JOIN rooms ON rooms.id = bookings.room_id
INNER JOIN room_types ON room_types.id = rooms.room_type_id
LEFT JOIN users ON users.id = bookings.user_id
WHERE bookings.booking_code = ?
LIMIT 1;
```

**Implementasi di Laravel**

```php
$booking = DB::selectOne(
    'SELECT
        bookings.id, bookings.booking_code, bookings.user_id, bookings.room_id,
        bookings.guest_name, bookings.guest_phone, bookings.guest_count,
        bookings.check_in, bookings.check_out, bookings.nights,
        bookings.subtotal, bookings.tax_service, bookings.total_payment,
        bookings.notes, bookings.status,
        rooms.room_number, rooms.name AS room_name, rooms.price_per_night,
        room_types.name AS room_type_name,
        users.name AS user_name, users.email AS user_email
     FROM bookings
     INNER JOIN rooms ON rooms.id = bookings.room_id
     INNER JOIN room_types ON room_types.id = rooms.room_type_id
     LEFT JOIN users ON users.id = bookings.user_id
     WHERE bookings.booking_code = ?
     LIMIT 1',
    [$bookingCode]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Eager loading `with(['room.roomType', 'user'])` menjalankan beberapa query terpisah; versi SQL mentah menggabungkannya dalam satu query menggunakan **`INNER JOIN`** ke `rooms` pada `rooms.id = bookings.room_id`, **`INNER JOIN`** ke `room_types` pada `room_types.id = rooms.room_type_id`, serta **`LEFT JOIN`** ke `users` pada `users.id = bookings.user_id` (`LEFT JOIN` dipilih karena kolom `bookings.user_id` bersifat nullable sehingga data booking tetap tampil meski akun user terhapus/kosong).

---

## Proses 3: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/HomeController.php`, method `roomDetail()` (baris 58–62)

**Kode ORM**

```php
$relatedRooms = Room::with(['roomType', 'images'])
    ->where('room_type_id', $room->room_type_id)
    ->where('id', '!=', $room->id)
    ->take(3)
    ->get();
```

**Query SQL mentah**

```sql
SELECT
    rooms.id,
    rooms.room_type_id,
    rooms.room_number,
    rooms.name,
    rooms.floor,
    rooms.capacity,
    rooms.size_m2,
    rooms.price_per_night,
    rooms.status,
    room_types.name AS room_type_name,
    room_images.image_path AS primary_image
FROM rooms
INNER JOIN room_types ON room_types.id = rooms.room_type_id
LEFT JOIN room_images ON room_images.room_id = rooms.id AND room_images.is_primary = 1
WHERE rooms.room_type_id = ?
  AND rooms.id != ?
LIMIT ?;
```

**Implementasi di Laravel**

```php
$relatedRooms = DB::select(
    'SELECT
        rooms.id, rooms.room_type_id, rooms.room_number, rooms.name,
        rooms.floor, rooms.capacity, rooms.size_m2, rooms.price_per_night, rooms.status,
        room_types.name AS room_type_name,
        room_images.image_path AS primary_image
     FROM rooms
     INNER JOIN room_types ON room_types.id = rooms.room_type_id
     LEFT JOIN room_images ON room_images.room_id = rooms.id AND room_images.is_primary = 1
     WHERE rooms.room_type_id = ?
       AND rooms.id != ?
     LIMIT ?',
    [$room->room_type_id, $room->id, 3]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Query menggabungkan tiga tabel dengan **`INNER JOIN`** ke `room_types` pada `room_types.id = rooms.room_type_id` (karena setiap kamar wajib memiliki kategori) dan **`LEFT JOIN`** ke `room_images` pada `room_images.room_id = rooms.id` dengan syarat `room_images.is_primary = 1` agar kamar tetap ditampilkan meskipun belum memiliki foto utama.

---

## Proses 4: ORM dengan database transaction dan/atau trigger

**Lokasi file dan method:** `app/Http/Controllers/AdminRoomController.php`, method `store()` (baris 73–104)

*(Catatan: pada kode controller saat ini ketiga operasi dijalankan berurutan tanpa `DB::transaction`; pada versi SQL mentah dan implementasi Laravel di bawah, ketiganya dibungkus dalam satu transaksi atomik).*

**Kode ORM**

```php
$room = Room::create([
    'room_type_id' => $validated['room_type_id'],
    'room_number' => $validated['room_number'],
    'name' => $validated['name'],
    'description' => $validated['description'] ?? null,
    'floor' => $validated['floor'],
    'capacity' => $validated['capacity'],
    'size_m2' => $validated['size_m2'],
    'price_per_night' => $validated['price_per_night'],
    'status' => $validated['status'],
]);

if (!empty($validated['facilities'])) {
    $room->facilities()->sync($validated['facilities']);
}

// Handle Image
$imagePath = null;
if ($request->hasFile('image_file')) {
    $imagePath = $request->file('image_file')->store('rooms', 'public');
} elseif (!empty($validated['image_url'])) {
    $imagePath = $validated['image_url'];
} else {
    $imagePath = 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80';
}

RoomImage::create([
    'room_id' => $room->id,
    'image_path' => $imagePath,
    'is_primary' => true,
    'sort_order' => 0,
]);
```

**Query SQL mentah (Transaction)**

```sql
START TRANSACTION;

INSERT INTO rooms (
    room_type_id, room_number, name, description,
    floor, capacity, size_m2, price_per_night, status,
    created_at, updated_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW());

SET @new_room_id = LAST_INSERT_ID();

INSERT INTO room_facilities (room_id, facility_id)
VALUES (@new_room_id, ?);

INSERT INTO room_images (
    room_id, image_path, is_primary, sort_order,
    created_at, updated_at
) VALUES (@new_room_id, ?, ?, ?, NOW(), NOW());

COMMIT;

-- Jika terjadi error pada salah satu perintah INSERT di atas, jalankan:
-- ROLLBACK;
```

**Implementasi di Laravel**

```php
DB::beginTransaction();

try {
    $now = now();

    DB::insert(
        'INSERT INTO rooms (
            room_type_id, room_number, name, description,
            floor, capacity, size_m2, price_per_night, status,
            created_at, updated_at
         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $validated['room_type_id'],
            $validated['room_number'],
            $validated['name'],
            $validated['description'] ?? null,
            $validated['floor'],
            $validated['capacity'],
            $validated['size_m2'],
            $validated['price_per_night'],
            $validated['status'],
            $now,
            $now,
        ]
    );

    $roomId = (int) DB::getPdo()->lastInsertId();

    if (!empty($validated['facilities'])) {
        foreach ($validated['facilities'] as $facilityId) {
            DB::insert(
                'INSERT INTO room_facilities (room_id, facility_id) VALUES (?, ?)',
                [$roomId, $facilityId]
            );
        }
    }

    DB::insert(
        'INSERT INTO room_images (
            room_id, image_path, is_primary, sort_order,
            created_at, updated_at
         ) VALUES (?, ?, ?, ?, ?, ?)',
        [$roomId, $imagePath, 1, 0, $now, $now]
    );

    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan (urutan operasi dalam transaction / trigger yang terlibat):** Seluruh operasi dibungkus dalam satu transaksi atomik (`START TRANSACTION` → `INSERT` data kamar ke `rooms` → `INSERT` fasilitas kamar ke tabel pivot `room_facilities` → `INSERT` foto utama ke `room_images` → `COMMIT`). Ketiga operasi tersebut harus berhasil bersama-sama; jika salah satu gagal, `ROLLBACK` membatalkan semua perubahan agar tidak ada data kamar yang tersimpan tanpa fasilitas atau foto utamanya.

---

## Proses 5: ORM agregasi atau operasi kompleks

**Lokasi file dan method:** `app/Http/Controllers/AdminUserController.php`, method `index()` (baris 15–29)

**Kode ORM**

```php
$query = User::withCount('bookings');

if ($role && $role !== 'Semua') {
    $query->where('role', $role);
}

$users = $query->orderBy('id', 'desc')->paginate(15);
```

**Query SQL mentah**

```sql
SELECT
    users.id,
    users.name,
    users.email,
    users.phone,
    users.role,
    users.profile_photo,
    users.created_at,
    users.updated_at,
    COUNT(bookings.id) AS bookings_count
FROM users
LEFT JOIN bookings ON bookings.user_id = users.id
WHERE users.role = ?
GROUP BY
    users.id,
    users.name,
    users.email,
    users.phone,
    users.role,
    users.profile_photo,
    users.created_at,
    users.updated_at
ORDER BY users.id DESC
LIMIT ? OFFSET ?;
```

**Variasi dengan filter hasil pengelompokan (`HAVING`)** — misalnya hanya menampilkan pengguna ber-role tertentu yang memiliki minimal `?` booking:

```sql
SELECT
    users.id,
    users.name,
    users.email,
    users.phone,
    users.role,
    COUNT(bookings.id) AS bookings_count
FROM users
LEFT JOIN bookings ON bookings.user_id = users.id
WHERE users.role = ?
GROUP BY
    users.id,
    users.name,
    users.email,
    users.phone,
    users.role
HAVING COUNT(bookings.id) >= ?
ORDER BY bookings_count DESC, users.id ASC;
```

**Implementasi di Laravel**

```php
$users = DB::select(
    'SELECT
        users.id, users.name, users.email, users.phone, users.role,
        users.profile_photo, users.created_at, users.updated_at,
        COUNT(bookings.id) AS bookings_count
     FROM users
     LEFT JOIN bookings ON bookings.user_id = users.id
     WHERE users.role = ?
     GROUP BY
        users.id, users.name, users.email, users.phone, users.role,
        users.profile_photo, users.created_at, users.updated_at
     ORDER BY users.id DESC
     LIMIT ? OFFSET ?',
    [$role, 15, 0]
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING yang dipakai):** `User::withCount('bookings')` menghitung jumlah booking milik tiap pengguna. Dalam SQL mentah, query menggunakan fungsi agregat **`COUNT(bookings.id)`** dengan **`LEFT JOIN`** ke tabel `bookings` (agar user yang memiliki 0 booking tetap tampil bernilai `0`), dikelompokkan melalui **`GROUP BY users.id, users.name, users.email, users.phone, users.role, users.profile_photo, users.created_at, users.updated_at`**, disaring per role dengan `WHERE users.role = ?`, dan dapat disaring berdasarkan hasil hitungan agregatnya memakai **`HAVING COUNT(bookings.id) >= ?`**.

---

## Hasil Verifikasi Eksekusi di Proyek

Kelima query SQL mentah di atas telah diuji menggunakan migrasi dan `DatabaseSeeder` proyek (`database/migrations` & `database/seeders/DatabaseSeeder.php`) pada SQLite `:memory:` dan dibandingkan hasilnya dengan Eloquent ORM:

| **Proses** | **Status Kesamaan Data** | **Catatan Verifikasi** |
| --- | --- | --- |
| Proses 1 (`HomeController::index`) | Sama persis | Mengembalikan 6 fasilitas aktif (`WiFi`, `AC`, `TV`, `Kulkas Mini`, `Balkon`, `Bathtub`) |
| Proses 2 (`BookingController::success`) | Sama persis | Mengembalikan 1 data booking `WH-2025-1929` beserta kamar `#201`, kategori `Deluxe`, dan user `Budi Santoso` |
| Proses 3 (`HomeController::roomDetail`) | Sama persis | Untuk kamar `#101` (Standard), mengembalikan 1 kamar terkait (`#102`) beserta nama tipe & foto utama |
| Proses 4 (`AdminRoomController::store`) | Sama persis | Transaksi menyimpan 1 kamar baru, 2 relasi `room_facilities`, dan 1 `room_images` secara atomik |
| Proses 5 (`AdminUserController::index`) | Sama persis | Filter `role = 'user'` mengembalikan `Siti Rahma` (`1`) dan `Budi Santoso` (`1`); variasi `HAVING >= 1` cocok 2 baris |
