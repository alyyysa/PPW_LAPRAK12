# 🎓 Praktikum Pemrograman Web 1 — BAB XIII PHP

**Nama:** [Nama Anda]  
**NIM:** [NIM Anda]  
**Kelas:** [Kelas Anda]

---

## 📋 Daftar Tugas

| No | Tugas | Status |
|----|-------|--------|
| 1 | CRUD Mahasiswa dengan Bootstrap | ✅ |
| 2 | Export Database (.sql) | ✅ |
| 3a | Form Konversi Nilai (Grade A–E) | ✅ |
| 3b | Form Pendataan Mahasiswa + Predikat IPK | ✅ |

---

## 🗂 Struktur Project

```
praktikum_web/
├── database.sql                        ← Export database
│
├── mahasiswa_crud/                     ← Tugas 1: CRUD Bootstrap
│   ├── config/
│   │   └── db.php                      ← Konfigurasi koneksi DB
│   ├── index.php                       ← Read (tampil semua data)
│   ├── create.php                      ← Create (tambah data)
│   ├── edit.php                        ← Update (edit data)
│   └── delete.php                      ← Delete (hapus data)
│
├── konversi_nilai/                     ← Tugas 3a: Konversi Nilai
│   └── konversi_nilai.php
│
└── pendataan_mahasiswa/                ← Tugas 3b: Pendataan Mahasiswa
    └── pendataan_mahasiswa.php
```

---

## ⚙️ Cara Setup

### 1. Persyaratan
- PHP 7.4+ atau PHP 8.x
- MySQL / MariaDB
- Web server (XAMPP / Laragon / WAMP)

### 2. Import Database
1. Buka **phpMyAdmin**
2. Klik **Import**
3. Pilih file `database.sql`
4. Klik **Go**

### 3. Konfigurasi Koneksi
Edit file `mahasiswa_crud/config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // ← Ganti jika ada password
define('DB_NAME', 'praktikum_web');
```

### 4. Jalankan Project
Letakkan folder `praktikum_web/` di dalam:
- **XAMPP**: `C:/xampp/htdocs/`
- **Laragon**: `C:/laragon/www/`

Akses di browser:
```
http://localhost/praktikum_web/mahasiswa_crud/        ← CRUD
http://localhost/praktikum_web/konversi_nilai/konversi_nilai.php
http://localhost/praktikum_web/pendataan_mahasiswa/pendataan_mahasiswa.php
```

---

## 📸 Fitur

### 🗄 CRUD Mahasiswa (Bootstrap)
- **Create**: Form tambah data dengan validasi
- **Read**: Tabel data mahasiswa + fitur pencarian
- **Update**: Form edit data dengan pre-fill
- **Delete**: Konfirmasi hapus data
- Menampilkan **predikat kelulusan** berdasarkan IPK
- Desain responsif dengan **Bootstrap 5.3**

### 🔢 Konversi Nilai
- Input nilai angka 0–100
- Output grade huruf: **A / B / C / D / E**
- Warna berbeda untuk setiap grade
- Tabel referensi grade

### 📝 Pendataan Mahasiswa
- Field: Nama, NIM, Prodi (dropdown), IPK, Semester
- **Validasi** semua field (kosong, format, range)
- **Aman dari XSS** (`htmlspecialchars` dengan `ENT_QUOTES`)
- Menampilkan data kembali setelah submit
- **Predikat kelulusan** berdasarkan IPK:
  - 🏆 Cumlaude (≥ 3.51)
  - 🌟 Sangat Memuaskan (3.01–3.50)
  - 👍 Memuaskan (2.76–3.00)
  - 📘 Cukup (2.00–2.75)
  - ❌ Tidak Memenuhi Syarat (< 2.00)

---

## 🔗 Link Repository

> **GitHub:** https://github.com/[username]/praktikum_web_bab13

---

*Praktikum Pemrograman Web 1 | BAB XIII – PHP Lanjutan*
