# App Penjualan 1 - CRUD + Login + Dashboard

Fitur:
- Login admin
- Logout
- Dashboard ringkasan kategori, produk, stok, dan nilai stok
- CRUD kategori
- CRUD produk
- Sidebar admin panel
- DataTables

Akun default:
- Email: admin@gmail.com
- Password: 12345678

Cara pasang ke project Laravel yang sudah dibuat:
1. Copy folder `app`, `database`, `public`, `resources`, dan `routes` ke root project Laravel.
2. Pilih Replace/Overwrite bila diminta.
3. Atur database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=penjualan
DB_USERNAME=root
DB_PASSWORD=
```

4. Jalankan:

```bash
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

5. Buka:

```text
http://127.0.0.1:8000/login
```

Jika tabel sudah pernah dibuat dan ingin reset data:

```bash
php artisan migrate:fresh --seed
```
