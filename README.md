# AmisBanget

Initial AmisBanget application

Aplikasi e-commerce ikan predator berbasis Laravel 12, Blade, Tailwind CSS 4, dan MySQL. Antarmuka AmisBanget memakai nuansa hutan dan perairan sungai Amazon.

## Fitur

- Login dan registrasi customer; halaman `/` selalu menjadi pintu masuk login.
- Hak akses terpisah untuk admin dan customer menggunakan middleware `role`.
- Edit profil akun (nama lengkap, nama panggilan, alamat, email, dan nomor HP) melalui menu profil di pojok kanan atas; logout tersedia di menu yang sama.
- Dashboard admin, CRUD kategori dan produk, unggah foto, stok, serta pemrosesan pesanan dan bukti transfer.
- Katalog dengan pencarian, filter kategori/ukuran, halaman detail, dan spesifikasi perawatan.
- Checkout dua langkah dengan data penerima dari profil, rekening pembayaran yang dapat dikelola admin, unggah bukti transfer, dan status pembayaran terpisah dari status pengiriman.
- Pemantauan akun dan role admin/customer untuk admin; tombol plus/minus pada jumlah produk di keranjang.
- Navigasi admin tetap pada layar saat konten bergulir dan tata letak responsif.
- Seeder akun demo, kategori, dan produk.
- Foto demo Black Diamond Stingray, Peacock Bass Blue Azul, Peacock Bass Monoculus, Peacock Bass Fogo, Payara Armatus, Super Red Arowana, Giant Snakehead, African Tigerfish, Wolf Fish Aimara, Alligator Gar, Red-Bellied Piranha, Black Piranha, Freshwater Barracuda, African Pike, Helicopter Catfish, dan Goliath Tigerfish.

## Struktur utama

```text
app/
  Http/Controllers/       AuthController, ProfileController, ShopController, AdminController
  Http/Middleware/        EnsureUserHasRole
  Models/                 User, Category, Product, Cart, Order, OrderItem
database/
  migrations/             Tabel user, katalog, keranjang, pesanan, item pesanan
  seeders/                Akun demo, kategori, produk
resources/
  css/app.css             Tema responsif dan komponen Tailwind
  views/auth/             Login dan registrasi
  views/shop/             Katalog, detail, cart, checkout, riwayat
  views/admin/            Dashboard, produk, kategori, pesanan
routes/web.php            Rute profil, customer, dan admin
public/images/            Logo ikan dan foto produk demo
```

## Menjalankan di Laragon (Windows)

1. Pastikan PHP 8.2+, Composer, Node.js/NPM dan MySQL aktif di Laragon.
2. Buat database MySQL kosong bernama `predator_fish` melalui HeidiSQL/phpMyAdmin.
3. Buka terminal di folder proyek, lalu jalankan:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
npm install
php artisan key:generate
```

4. Pastikan konfigurasi `.env` sesuai MySQL Laragon:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=predator_fish
DB_USERNAME=root
DB_PASSWORD=
```

5. Siapkan tabel, data demo, penyimpanan foto publik, lalu jalankan aplikasi:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk pengembangan frontend interaktif, jalankan `npm run dev` di terminal terpisah.

Foto produk demo disimpan di `public/images/products/`; gambar ikan yang diunggah admin tetap disimpan melalui disk `public` Laravel.
Sebelum pelanggan dapat membayar, admin perlu mengisi nama bank, nomor rekening, dan nama pemilik pada menu **Rekening pembayaran**.
Harga demo menggunakan estimasi untuk ukuran ikan yang dicantumkan; harga aktual dapat berubah sesuai ukuran, grade, sertifikat, dan kondisi ikan.

## Otomatisasi GitHub dan deploy Vercel

Workflow `.github/workflows/ci.yml` menjalankan tes Laravel, build frontend, dan build image Container setiap push ke `main` serta pull request ke `main`. Untuk deploy otomatis, hubungkan repository GitHub ke Vercel; Vercel akan membuat preview untuk pull request dan production deployment untuk push ke branch production.

### Buat repository GitHub

1. Buat repository kosong di GitHub (jangan tambahkan README atau `.gitignore` jika akan mendorong folder proyek yang sudah ada).
2. Dari PowerShell pada folder proyek, jalankan perintah berikut dan ganti URL dengan URL repository milik Anda:

```powershell
git init
git add .
git commit -m "Initial AmisBanget application"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

### Hubungkan Vercel

1. Di Vercel pilih **Add New → Project**, impor repository GitHub, lalu pilih **Container** sebagai framework/runtime. Container Runtime Vercel saat ini berstatus Beta. File `Dockerfile.vercel` menyiapkan Laravel 12, Apache/PHP 8.3 pada port 80, dan aset Vite.
2. Sebelum mengaktifkan traffic produksi, siapkan database MySQL eksternal dan dua bucket object storage S3-compatible: satu bucket publik untuk foto produk dan satu bucket privat untuk bukti transfer. Disk lokal Vercel bersifat sementara; unggahan harus memakai bucket persisten.
3. Isi Environment Variables di pengaturan proyek Vercel untuk **Production** dan **Preview**:

```dotenv
APP_KEY=base64:...                    # gunakan nilai baru dari `php artisan key:generate`
APP_URL=https://domain-produksi-anda
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stderr
LOG_LEVEL=info
DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
PUBLIC_DISK_DRIVER=s3
PUBLIC_DISK_URL=https://url-publik-bucket-anda
PRIVATE_DISK_DRIVER=s3
PRIVATE_AWS_BUCKET=nama-bucket-privat-bukti-transfer
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=...
AWS_ENDPOINT=...
AWS_USE_PATH_STYLE_ENDPOINT=false
```

Gunakan `APP_URL` HTTPS di produksi. Di balik proxy Vercel, Laravel memakai header `X-Forwarded-Proto` untuk menghasilkan URL aset HTTPS; tanpa skema HTTPS yang diteruskan ini, browser dapat memblokir CSS dan JavaScript sebagai mixed content.

Unggahan foto produk dan bukti transfer dibatasi 4 MB agar berada di bawah batas ukuran request Vercel. Untuk file lebih besar, kompres gambar sebelum mengunggah.

For TiDB Cloud Starter/Essential public connections, TLS is required. The Vercel container includes Debian's CA bundle at `/etc/ssl/certs/ca-certificates.crt`; set `MYSQL_ATTR_SSL_CA` to that path.

Untuk layanan S3-compatible seperti Cloudflare R2, gunakan endpoint dan URL publik yang diberikan penyedia. `AWS_BUCKET` harus menunjuk ke bucket foto produk yang publik; `PRIVATE_AWS_BUCKET` harus bucket terpisah yang privat dan tidak memiliki akses baca publik. Kredensial `AWS_*` digunakan untuk keduanya secara default, dan bisa dioverride dengan `PRIVATE_AWS_*` jika perlu. Aplikasi hanya menyajikan bukti transfer melalui route terautentikasi kepada pemilik pesanan atau admin. Jangan masukkan kredensial ke Git atau file `.env` yang di-commit. Gunakan `PUBLIC_DISK_URL` sebagai URL yang dapat diakses browser; endpoint S3 untuk koneksi API bisa berbeda.

4. Jalankan migrasi database **sekali sebelum membuka website untuk pengguna** dari lingkungan tepercaya yang memiliki akses ke database produksi:

```powershell
php artisan migrate --force
php artisan db:seed --force
```

Pastikan koneksi `DB_*` di lingkungan itu mengarah ke database produksi. Seeder membuat akun demo; segera ganti password admin setelah login pertama. Jangan menjalankan seeder lagi bila data akun/katalog produksi sudah disesuaikan.
5. Setelah import awal, setiap push ke branch production di GitHub memicu deployment Vercel. Periksa hasil tes pada tab **Actions** dan status deployment pada Vercel. Perubahan migrasi database berikutnya tetap perlu dijalankan secara terencana terhadap database produksi sebelum fitur baru digunakan.

Container build dijalankan dalam CI GitHub; local development di Laragon tetap memakai disk `local` dan `php artisan storage:link`.

### Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@predatorfish.com` | `password` |
| Customer | `customer@predatorfish.com` | `password` |

Ganti kata sandi demo sebelum aplikasi dipublikasikan.

## Menjalankan tes

```powershell
php artisan test
npm run build
```
