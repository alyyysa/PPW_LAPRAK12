# ☕ Coffee Mocktail Laboratory — Recipe Builder

Sistem CRUD berbasis PHP & MySQL untuk mengeksplorasi campuran kopi dengan bahan unik (buah, soda, dll.) ala mixology modern.

---

## 🗂 Struktur File

```
coffee_mocktail_lab/
├── config.php                  # Konfigurasi koneksi database
├── index.php                   # Halaman utama — Daftar Resep (Read + Delete)
├── create.php                  # Tambah resep baru (Create)
├── detail.php                  # Lihat detail resep (Read Detail)
├── edit.php                    # Edit resep (Update)
├── style.css                   # CSS custom tema kopi
├── coffee_mocktail_lab.sql     # File export database (phpMyAdmin)
└── README.md                   # Dokumentasi ini
```

---

## ⚙️ Cara Instalasi

### Persyaratan
- PHP >= 7.4
- MySQL / MariaDB
- Web server: Apache (XAMPP/WAMPP/Laragon) atau Nginx

### Langkah-langkah

1. **Copy folder project** ke direktori web server:
   - XAMPP: `C:/xampp/htdocs/coffee_mocktail_lab/`
   - Laragon: `C:/laragon/www/coffee_mocktail_lab/`

2. **Import database** lewat phpMyAdmin:
   - Buka `http://localhost/phpmyadmin`
   - Klik **Import** → pilih file `coffee_mocktail_lab.sql`
   - Klik **Go**
   - Database `coffee_mocktail_lab` dan tabel `recipes` akan otomatis terbuat beserta data contoh

3. **Konfigurasi koneksi** di `config.php` (jika perlu):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');    // sesuaikan username MySQL Anda
   define('DB_PASS', '');        // sesuaikan password MySQL Anda
   define('DB_NAME', 'coffee_mocktail_lab');
   ```

4. **Akses aplikasi** di browser:
   ```
   http://localhost/coffee_mocktail_lab/
   ```

---

## ✅ Fitur CRUD

| Operasi | File | Deskripsi |
|---------|------|-----------|
| **Create** | `create.php` | Tambah resep baru dengan validasi |
| **Read**   | `index.php`, `detail.php` | Daftar semua resep & detail per resep |
| **Update** | `edit.php` | Edit resep yang sudah ada |
| **Delete** | `index.php` (modal) | Hapus resep dengan konfirmasi modal |

---

## 🗃 Struktur Tabel `recipes`

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| `id` | INT AUTO_INCREMENT | Primary key |
| `name` | VARCHAR(100) | Nama resep |
| `base_coffee` | VARCHAR(100) | Jenis kopi dasar |
| `ingredients` | TEXT | Bahan-bahan (per baris) |
| `method` | ENUM | Shake / Stir / Build / Blend / Pour Over |
| `flavor_notes` | VARCHAR(255) | Catatan profil rasa |
| `difficulty` | ENUM | Easy / Medium / Hard |
| `created_at` | DATETIME | Waktu dibuat |
| `updated_at` | DATETIME | Waktu terakhir diperbarui |

---

## 🛠 Teknologi

- **Backend**: PHP 8 (MySQLi prepared statements)
- **Frontend**: Bootstrap 5.3 (CDN)
- **Database**: MySQL 8
- **Keamanan**: `htmlspecialchars()` untuk XSS prevention, prepared statements untuk SQL injection prevention

---

*Dibuat dengan ☕ untuk eksplorasi mixology kopi modern.*
