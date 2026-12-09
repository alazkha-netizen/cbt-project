# [Template Engineering Docs]

> **Status:** To-do / In progress / Done  
> **Priority:** High / Medium / Low  
> **Progress:** 0%  
> **Start Date:** YYYY-MM-DD  
> **End Date:** YYYY-MM-DD  

---

# Objective

[ Jelaskan apa yang ingin dicapai dan kenapa task ini dibutuhkan, dalam 1-2 kalimat. Cantumkan juga link referensi (desain, atau lainnya) ]

# Acceptance Criteria

- [ ] [ Daftar syarat yang bisa dijawab ya/tidak untuk menentukan task dianggap selesai ]
- [ ] [ Kriteria berikutnya ]

Out of scope: [ Tulis apa yang tidak termasuk dalam task ini ]

---

# Table

[ Informasi database yang dipakai atau diubah ]

- **Table name:** [ nama tabel ]
- **Model:** [ class model beserta namespace-nya ]
- **Migration:** [ nama file migration ]
- **Relasi:** [ hubungan dengan model lain (`hasMany`, `belongsTo`, dst.) ]
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| [ nama_kolom ] | [ tipe_data ] | [ Yes/No ] | [ nilai_default ] | [ keterangan ] |

# Controller & Route

[ Bagian backend yang menangani request ]

- **Controller:** [ class dan method yang dipakai ]

| Middleware | Route name | Method | URL |
| :--- | :--- | :--- | :--- |
| [ middleware ] | [ route.name ] | [ GET/POST/PUT/PATCH/DELETE ] | [ /url ] |

- **Validasi:**
  - `[field]`: [ aturan validasi tiap field ]
- **Hak akses:** [ role atau policy yang boleh mengakses ]

# View (Blade)

[ Lokasi file Blade dan komponen tampilan yang dipakai, misalnya form, tabel, modal, atau DataTables ]

- **File:** `resources/views/...`
- **Komponen:** [ daftar komponen UI ]

# Flow

[ Alur kerja dari aksi user sampai hasil akhir, ditulis berurutan dalam beberapa langkah singkat ]

1. [ Langkah 1 ]
2. [ Langkah 2 ]
3. [ Langkah 3 ]

# Code

[ Contoh potongan kode, query, atau request/response yang memperjelas cara kerjanya ]

```php
// routes/web.php atau Controller
```

---

# Edge Cases

- [ Kondisi tidak biasa atau risiko yang bisa membuat fitur bermasalah, beserta cara penanganannya ]

# Testing

- [ ] [ Kondisi normal ]
- [ ] [ Input tidak valid ]
- [ ] [ Perbedaan role / akses ditolak ]
- [ ] [ Performa data besar / kasus batas ]

# Deployment

- [ ] [ Langkah yang perlu dijalankan saat rilis (migrate, seeder, clear cache, perubahan `.env`) ]

- **Rollback:** [ Cara rollback jika ada masalah ]

# Changelog & Catatan

- `YYYY-MM-DD`: [ Riwayat perubahan per tanggal beserta alasannya, termasuk keputusan penting selama pengerjaan ]

# Definition of Done

- [ ] Sesuai acceptance criteria
- [ ] PR sudah di-merge (link: -)
- [ ] Testing selesai
- [ ] Dokumen ini diperbarui
