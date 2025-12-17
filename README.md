# Proyek Sistem Informasi Manajemen Bisnis - Toko Madu Barokah

Selamat datang di proyek Sistem Informasi Manajemen Bisnis Toko Madu Barokah. Aplikasi web ini dibangun untuk membantu mengelola berbagai aspek operasional dan penjualan Toko Madu Barokah, mulai dari manajemen produk, transaksi, pelanggan, hingga pelaporan.

## Daftar Isi

1.  [Fitur Utama](#fitur-utama)
2.  [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3.  [Struktur Direktori Proyek](#struktur-direktori-proyek)
4.  [Instalasi & Setup](#instalasi--setup)
5.  [Konfigurasi Environment](#konfigurasi-environment)
6.  [Modul Utama](#modul-utama)
7.  [Sistem Notifikasi](#sistem-notifikasi)
8.  [Integrasi API](#integrasi-api)
9.  [Masalah Umum & Solusi](#masalah-umum--solusi)

## Fitur Utama

### Admin Panel
* **Dashboard Admin**: Tampilan ringkasan dan statistik penting bisnis
* **Manajemen Produk**: CRUD untuk produk dengan detail, harga, stok, dan gambar
* **Manajemen Kategori**: Pengelompokan produk berdasarkan kategori
* **Manajemen Transaksi**: Pencatatan transaksi, pembaruan status, dan detail item
* **Manajemen Pelanggan**: Informasi pelanggan dan riwayat transaksi
* **Manajemen Pengiriman**: Pelacakan status dan nomor resi
* **Sistem Pelaporan PDF**: Laporan transaksi, penjualan, pelanggan dengan filter periode
* **Pengaturan Toko**: Konfigurasi toko dan notifikasi dari dashboard admin

### Pembeli (Frontend)
* **Katalog Produk**: Browsing dan pencarian produk
* **Keranjang Belanja**: Manajemen cart dengan kalkulasi otomatis
* **Checkout**: Proses pemesanan dengan pilihan pengiriman
* **Riwayat Transaksi**: Melihat status dan detail pesanan
* **Tracking Pengiriman**: Lacak paket real-time dengan timeline visual
* **Cancel Order**: Pembeli dapat membatalkan pesanan (status pending)
* **Konfirmasi Penerimaan**: Konfirmasi pesanan sudah diterima

### Sistem Notifikasi
* **Multi-Driver**: Log (development), Telegram (testing), Fonnte WhatsApp (production)
* **Notifikasi Otomatis**:
  - Checkout berhasil
  - Pembayaran berhasil (manual & Tripay callback)
  - Pesanan dikirim (dengan nomor resi)
  - Pesanan selesai
  - Pesanan dibatalkan (pembeli/admin/sistem)

## Teknologi yang Digunakan

### Backend
* PHP 8.x
* Laravel 10.x Framework
* MySQL / MariaDB

### Frontend
* Blade Templating Engine
* Bootstrap 5 / SB Admin 2
* JavaScript / jQuery
* SweetAlert2 untuk konfirmasi dialog

### Integrasi Pihak Ketiga
| Service | Fungsi | Keterangan |
|---------|--------|------------|
| **Tripay** | Payment Gateway | Sandbox & Production |
| **RajaOngkir** | Cek Ongkos Kirim | API Starter/Pro |
| **Binderbyte** | Tracking Resi | Primary tracking source |
| **Fonnte** | WhatsApp API | Notifikasi production (1000 pesan/bulan gratis) |
| **Telegram Bot** | Notifikasi Testing | Untuk development/testing |

## Struktur Direktori Proyek

```
madubarokah/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── PesananController.php      # Manajemen pesanan admin
│   │   │   ├── ShopSettingsController.php # Pengaturan toko & notifikasi
│   │   │   └── LaporanController.php      # Sistem pelaporan
│   │   ├── Api/
│   │   │   └── TripayCallbackController.php # Callback payment gateway
│   │   ├── CartController.php             # Keranjang & checkout
│   │   ├── HistoryController.php          # Riwayat & cancel order pembeli
│   │   └── ShippingController.php         # Tracking pengiriman
│   ├── Services/
│   │   ├── NotificationService.php        # Multi-driver notification
│   │   ├── RajaOngkirService.php          # Ongkir & tracking
│   │   └── TripayService.php              # Payment gateway
│   └── Models/
├── config/
│   ├── services.php                       # Konfigurasi API services
│   ├── shop.php                           # Konfigurasi toko
│   └── tripay.php                         # Konfigurasi Tripay
├── resources/views/
│   ├── admin/
│   │   ├── pesanan/                       # Views manajemen pesanan
│   │   ├── settings/shop.blade.php        # Pengaturan toko & notifikasi
│   │   └── laporan/                       # Views laporan
│   └── pembeli/
│       ├── cart/                          # Keranjang belanja
│       ├── checkout/                      # Proses checkout
│       └── histori/                       # Riwayat transaksi & tracking
├── routes/
│   ├── web.php                            # Routes web
│   └── api.php                            # Routes API (callback, tracking)
└── .env                                   # Environment configuration
```

## Instalasi & Setup

### 1. Clone Repository
```bash
git clone [URL_REPOSITORY]
cd madubarokah
```

### 2. Install Dependensi
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database
```bash
# Konfigurasi database di .env terlebih dahulu
php artisan migrate
php artisan db:seed
```

### 5. Build Assets
```bash
npm run build
# atau untuk development
npm run dev
```

### 6. Jalankan Server
```bash
php artisan serve
```

## Konfigurasi Environment

### Database
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=madubarokah
DB_USERNAME=root
DB_PASSWORD=
```

### RajaOngkir (Ongkos Kirim)
```env
RAJAONGKIR_API_KEY=your_api_key
RAJAONGKIR_TYPE=starter
```

### Binderbyte (Tracking Resi)
```env
BINDERBYTE_API_KEY=your_api_key
```

### Tripay (Payment Gateway)
```env
TRIPAY_API_KEY=your_api_key
TRIPAY_PRIVATE_KEY=your_private_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_BASE_URL=https://tripay.co.id/api-sandbox
TRIPAY_CALLBACK_URL=http://yoursite.com/api/tripay/callback
TRIPAY_RETURN_URL=http://yoursite.com/api/tripay/return
```

### Sistem Notifikasi
```env
# Driver: 'log' (development), 'telegram' (testing), 'fonnte' (production)
NOTIFICATION_DRIVER=telegram
NOTIFICATION_ENABLED=true

# Telegram Bot (untuk testing)
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id

# Fonnte WhatsApp (untuk production)
FONNTE_API_TOKEN=your_fonnte_token
```

## Modul Utama

### Manajemen Transaksi (Admin)
Status transaksi yang tersedia:
- `pending` - Menunggu pembayaran
- `dibayar` - Pembayaran diterima
- `diproses` - Sedang dikemas
- `dikirim` - Dalam pengiriman
- `selesai` - Pesanan selesai
- `batal` - Dibatalkan

Admin dapat:
- Konfirmasi pembayaran manual
- Input nomor resi pengiriman
- Batalkan pesanan dengan alasan
- Tandai pesanan selesai

### Cancel Order
**Pembeli** dapat membatalkan pesanan dengan kondisi:
- Status masih `pending` (belum bayar)
- Stok otomatis dikembalikan
- Notifikasi dikirim ke pembeli

**Admin** dapat membatalkan pesanan:
- Dengan alasan pembatalan
- Berlaku untuk semua status
- Jika sudah dibayar, informasi refund ditampilkan

### Tracking Pengiriman
Menggunakan 2 sumber API:
1. **Binderbyte** (Primary) - Database lebih lengkap
2. **RajaOngkir** (Fallback) - Backup jika Binderbyte gagal

Fitur:
- Timeline visual dengan status pengiriman
- Informasi lokasi dan waktu update
- Support kurir: JNE, J&T, SiCepat, POS, dll.

## Sistem Notifikasi

### Driver Tersedia

| Driver | Kegunaan | Konfigurasi |
|--------|----------|-------------|
| `log` | Development | Tidak perlu konfigurasi, output ke `storage/logs` |
| `telegram` | Testing | Perlu `TELEGRAM_BOT_TOKEN` dan `TELEGRAM_CHAT_ID` |
| `fonnte` | Production | Perlu `FONNTE_API_TOKEN` dari fonnte.com |

### Setup Telegram Bot
1. Buat bot di @BotFather Telegram
2. Dapatkan bot token
3. Kirim pesan ke bot Anda
4. Akses `https://api.telegram.org/bot{TOKEN}/getUpdates` untuk mendapatkan chat_id
5. Masukkan ke `.env` atau admin settings

### Setup Fonnte (Production)
1. Daftar di [fonnte.com](https://fonnte.com)
2. Hubungkan nomor WhatsApp
3. Dapatkan API Token
4. Masukkan ke admin settings

### Pengaturan via Admin Dashboard
Akses: `Admin > Pengaturan Toko > Pengaturan Notifikasi`
- Pilih driver aktif
- Enable/disable notifikasi
- Konfigurasi token
- Test kirim notifikasi

## Integrasi API

### Tripay Callback
Endpoint: `POST /api/tripay/callback`
- Menerima notifikasi pembayaran dari Tripay
- Auto-update status transaksi
- Mengirim notifikasi ke pembeli

### Tracking API
Endpoint: `GET /api/tracking/{courier}/{awb}`
- Mengambil data tracking dari Binderbyte/RajaOngkir
- Response format JSON dengan history pengiriman

## Masalah Umum & Solusi

### Notifikasi Tidak Terkirim
1. Cek driver yang aktif di admin settings
2. Pastikan token/credential sudah benar
3. Cek log di `storage/logs/laravel.log`
4. Gunakan tombol "Kirim Test" untuk verifikasi

### Tracking Resi Error "Invalid AWB"
- Pastikan nomor resi benar
- Coba beberapa jam setelah pengiriman (data butuh waktu sinkronisasi)
- Cek di website kurir langsung untuk verifikasi

### Callback Tripay Tidak Masuk
1. Pastikan URL callback bisa diakses publik
2. Cek signature verification di log
3. Gunakan ngrok untuk testing localhost

### Config Tidak Update
Setelah mengubah `.env`, jalankan:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## License

Proyek ini dikembangkan untuk Toko Madu Barokah.

## Contact

Untuk pertanyaan atau dukungan, hubungi tim pengembang.
