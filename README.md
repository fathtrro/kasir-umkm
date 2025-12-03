**Kasir UMKM**

Aplikasi Point-of-Sale (POS) sederhana untuk usaha mikro/kecil menengah, dibuat dengan PHP, MySQL, dan frontend HTML/CSS/JS ringan.

**Ringkasan**:
- **Tech:** PHP (PDO), MySQL/MariaDB, Vanilla JS, CSS
- **Tujuan:** Kelola produk, pelanggan, transaksi penjualan, dan laporan sederhana

**Cepat Mulai**:
- Persyaratan: `PHP` (dengan ekstensi PDO), `MySQL`/`MariaDB`, dan server lokal (mis. Laragon, XAMPP)
- Tempatkan folder proyek di root web server (mis: `C:\laragon\www\kasir-umkm`).
- Buat database `db_kasir` dan impor skema jika tersedia (file SQL ada terpisah pada repo atau backup Anda).
- Mulai server (Laragon): buka browser ke `http://localhost/kasir-umkm/` lalu buka `login.html`.

**Konfigurasi Database**:
- Edit `api/config.php` jika perlu sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

**Autentikasi & Alur Login**:
- Endpoint login: `POST api/auth.php` dengan JSON `{ "username": "...", "password": "..." }`.
- Cek status sesi: `GET api/auth.php?check=1` (mengembalikan `{ authenticated: true, user: {...} }` jika sesi valid).
- Logout: `POST api/auth.php` dengan body `{ "action": "logout" }`.

- Setelah login berhasil, frontend menyimpan data user (tanpa password) ke `localStorage` dengan key `appUser` untuk akses UI cepat.
  - Kode yang menyimpan ini ada di `login.html` (panggilan fetch) dan `assets/js/app.js` (fungsi `checkAuth()` juga menyimpan user saat memeriksa sesi).

**Fungsi Frontend Penting** (di `assets/js/app.js`):
- `checkAuth()` — memeriksa `api/auth.php?check=1`, bila tidak terautentikasi redirect ke `login.html`.
- `logout()` — memanggil `api/auth.php` untuk logout, menghapus `localStorage` `appUser`, lalu redirect.
- `getCurrentUser()` — mengambil user saat ini dari `localStorage` (mengembalikan objek user atau `null`).
- `formatNumber()` dan `showNotification()` — helper umum untuk format angka dan menampilkan toast.

**Struktur File Utama**:
- `index.html` — Halaman utama / POS
- `manage-stock.html` — Kelola stok produk
- `customer.html` — Kelola pelanggan
- `report.html` — Laporan penjualan
- `dashboard.html` — Dashboard ringkasan
- `login.html` — Form login
- `assets/css/app.css` — Gaya bersama dan layout
- `assets/js/app.js` — Logika aplikasi bersama (auth, helper, notifikasi)
- `api/` — Endpoint PHP (lihat `api/README.md`)

**Contoh Pengujian Login (PowerShell)**:
```powershell
Invoke-RestMethod -Uri 'http://localhost/kasir-umkm/api/auth.php' -Method Post -ContentType 'application/json' -Body '{"username":"admin","password":"admin"}' -SessionVariable session
```

Setelah login di UI, buka DevTools (F12) → Application → Local Storage → `http://localhost` → cek `appUser` untuk memastikan data user tersimpan.

**Keamanan & Catatan**:
- Jangan menyimpan password atau data sensitif di `localStorage`.
- `localStorage` dipakai hanya untuk metadata user (nama, id, role) agar UI bisa menampilkan info user tanpa request berulang.
- Untuk produksi, pertimbangkan penggunaan HTTPS, CSRF protection, dan token-based auth jika perlu.

**Changelog (edit terakhir)**:
- Memperbarui `assets/css/app.css` untuk memperbaiki styling dan konsistensi.
- Menambahkan/merapihkan helper di `assets/js/app.js`: `getCurrentUser()`, `checkAuth()`, `logout()`, `formatNumber()`, `showNotification()`.
- Memodifikasi `login.html` agar menyertakan `credentials: 'same-origin'` pada fetch dan menyimpan `data.user` ke `localStorage` (`appUser`) setelah login sukses.

**Langkah Berikutnya (opsional)**:
- Tambahkan tampilan nama user di header: panggil `getCurrentUser()` dan tampilkan `user.name`.
- Pindahkan konfigurasi DB ke environment file jika perlu.

Jika perlu, saya bisa menambahkan dokumentasi lebih detail untuk endpoint lain (produk, penjualan, pelanggan) atau menyiapkan skrip SQL initial.
