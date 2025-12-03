**API: Kasir UMKM**

Dokumentasi singkat endpoint API yang tersedia di folder `api/`.

**Lokasi file penting**:
- `api/auth.php` — endpoint autentikasi (login, logout, cek sesi)
- `api/config.php` — konfigurasi koneksi database (PDO)
- `api/produk.php`, `api/penjualan.php`, `api/pelanggan.php`, `api/transaksi.php` — endpoint terkait domain (jika ada/tersedia)

**auth.php**
- POST (login):
  - URL: `api/auth.php`
  - Body JSON: `{ "username": "...", "password": "..." }`
  - Response (sukses): `{ "success": true, "user": { "id": 1, "username": "admin", "name": "Administrator", "role": "admin" } }`
  - Catatan: response tidak menyertakan password.

- GET (cek sesi):
  - URL: `api/auth.php?check=1`
  - Response jika terautentikasi: `{ "authenticated": true, "user": {...} }`
  - Response jika tidak: status HTTP 401 atau `{ "authenticated": false }`.

- POST (logout):
  - URL: `api/auth.php`
  - Body JSON: `{ "action": "logout" }`
  - Response: `{ "success": true }` dan session di-server dihapus.

**Contoh curl (Linux/macOS)**:
```bash
curl -X POST 'http://localhost/kasir-umkm/api/auth.php' \
  -H 'Content-Type: application/json' \
  -d '{"username":"admin","password":"admin"}'
```

**Contoh PowerShell (Windows)**:
```powershell
Invoke-RestMethod -Uri 'http://localhost/kasir-umkm/api/auth.php' -Method Post -ContentType 'application/json' -Body '{"username":"admin","password":"admin"}' -SessionVariable session
```

**Catatan Implementasi**:
- `auth.php` menggunakan PHP session untuk menyimpan status login di server.
- Frontend mengirimkan request login dan menerima objek `user`; frontend menyimpan metadata user ke `localStorage` pada key `appUser`.
- Untuk endpoint lain (produk, penjualan, pelanggan), cek file masing-masing untuk parameter dan response.

Jika Anda ingin, saya bisa menambahkan contoh request/response untuk `produk.php` dan endpoint lainnya.
