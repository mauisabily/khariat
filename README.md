# 🕌 Sistem e-Khairat Kematian Masjid

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel)
![Filament](https://img.shields.io/badge/Filament-4.x-FF3366?style=for-the-badge&logo=laravel)
![MariaDB](https://img.shields.io/badge/MariaDB-11.4-003545?style=for-the-badge&logo=mariadb)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3)
![PHP](https://img.shields.io/badge/PHP-8.5+-777BB4?style=for-the-badge&logo=php)

*Sistem Pengurusan Khairat Kematian Masjid yang Moden, Efisien & Mesra Pengguna*

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](https://github.com/username/e-khairat/pulls)

</div>

---

## 📋 Isi Kandungan

- [Tentang Projek](#tentang-projek)
- [Ciri-Ciri Utama](#ciri-ciri-utama)
- [Teknologi](#teknologi)
- [Tangkapan Skrin](#tangkapan-skrin)
- [Prasyarat](#prasyarat)
- [Pemasangan](#pemasangan)
- [Konfigurasi Payment Gateway](#konfigurasi-payment-gateway)
- [Struktur Pangkalan Data](#struktur-pangkalan-data)
- [Peranan Pengguna](#peranan-pengguna)
- [Modul Sistem](#modul-sistem)
- [Roadmap](#roadmap)
- [Penyumbang](#penyumbang)
- [Lesen](#lesen)
- [Sokongan](#sokongan)

---

## 🎯 Tentang Projek

**Sistem e-Khairat Kematian Masjid** adalah platform digital yang dibangunkan untuk memudahkan pengurusan khairat kematian di masjid-masjid di Malaysia. Sistem ini mengintegrasikan pengurusan ahli, kewangan, dan komunikasi dalam satu platform yang efisien.

Dibangunkan menggunakan teknologi terkini, sistem ini menawarkan pengalaman pengguna yang lancar untuk pentadbir masjid dan ahli kariah.

### Objektif Sistem:
- ✅ Memudahkan pendaftaran dan pengurusan ahli khairat
- ✅ Mengautomasikan penjanaan yuran dan pemantauan bayaran
- ✅ Menyediakan laporan kewangan yang telus dan terperinci
- ✅ Meningkatkan kecekapan komunikasi melalui notis automatik
- ✅ Mendigitalkan rekod dan dokumen penting

---

## ✨ Ciri-Ciri Utama

### 🛡️ Panel Pentadbir (Admin)
| Modul | Ciri-Ciri |
|-------|-----------|
| **Pendaftaran Ahli** | • Pendaftaran ahli baru & tanggungan<br>• Pengesahan dokumen (IC, sijil)<br>• Import/eksport data ahli |
| **Pengurusan Yuran** | • Penjanaan yuran automatik<br>• Konfigurasi kadar yuran<br>• Pengecualian & diskaun |
| **Pemantauan Bayaran** | • Dashboard kewangan real-time<br>• Status bayaran (dibayar/tertunggak)<br>• Rekod transaksi terperinci |
| **Laporan & Analitik** | • Graf pendaftaran ahli<br>• Laporan kewangan bulanan/tahunan<br>• Muat turun Excel/PDF |
| **Notis & Komunikasi** | • Penjanaan notis peringatan automatik<br>• Template notis disesuaikan<br>• Log penghantaran |

### 👥 Panel Ahli
| Modul | Ciri-Ciri |
|-------|-----------|
| **Pendaftaran Online** | • Borang pendaftaran digital<br>• Muat naik dokumen terus<br>• Pengesahan automatik |
| **Pembayaran Yuran** | • Pembayaran manual (rekod sendiri)<br>• Pindahan bank (upload resit)<br>• Payment Gateway AffanPay |
| **Pengurusan Profil** | • Kemaskini butiran ahli & tanggungan<br>• Pengurusan dokumen<br>• Sejarah pembayaran |
| **Resit Digital** | • Muat turun resit automatik<br>• Rekod lengkap pembayaran<br>• Format PDF profesional |
| **Semakan Status** | • Status yuran terkini<br>• Notifikasi pembayaran<br>• Carta aliran bayaran |

---

## 🔧 Teknologi

### Backend
- **Laravel 13** - Framework PHP terkini dengan prestasi optimum
- **PHP 8.2+** - Bahasa pengaturcaraan dengan fitur moden
- **MariaDB 11.4** - Pangkalan data berprestasi tinggi
- **RESTful API** - Integrasi mudah dengan sistem lain

### Frontend
- **Filament 4** - Admin panel framework yang pantas
- **CSS3** - Styling moden tanpa framework berat
- **Alpine.js** - Interaktiviti minimal
- **Responsive Design** - Mesra mobile & tablet

### Integrasi
- **AffanPay** - Payment gateway patuh syariah
- **Laravel Excel** - Eksport laporan ke Excel
- **Laravel DomPDF** - Penjanaan resit PDF
- **Laravel Notifications** - Sistem notifikasi

---

## 📸 Tangkapan Skrin

<details>
<summary><b>🖥️ Dashboard Admin</b></summary>

```
+-----------------------------------------------+
|  e-KHAIRAT MASJID              [Admin] [Logout]|
+-----------------------------------------------+
|                                                |
|  [Dashboard] [Ahli] [Yuran] [Laporan] [Notis] |
|                                                |
|  +-------------------+  +-------------------+  |
|  | Jumlah Ahli: 1,234|  | Yuran Dikumpul:   |  |
|  |                   |  | RM 45,678.90      |  |
|  +-------------------+  +-------------------+  |
|                                                |
|  [Graf Pendaftaran Ahli]                      |
|  ████░░░░░░░░░░ (Jan: 45)                     |
|  ██████░░░░░░░░ (Feb: 67)                     |
|                                                |
+-----------------------------------------------+
```
</details>

---

## 📋 Prasyarat

Sebelum memulakan pemasangan, pastikan anda mempunyai:

- **PHP 8.5** atau lebih tinggi
- **Composer 2.x**
- **Node.js 18+** & NPM 9+
- **MariaDB 11.4** atau MySQL 8.0+
- **Web Server** (Apache/Nginx)
- **Git**

### Ekstensi PHP Diperlukan:
```bash
php8.5-bcmath
php8.5-curl
php8.5-fileinfo
php8.5-gd
php8.5-mbstring
php8.5-mysql
php8.5-xml
php8.5-zip
```

---

## 🚀 Pemasangan

### 1. Clone Repository
```bash
git clone https://github.com/username/e-khairat.git
cd e-khairat
```

### 2. Instal Dependensi
```bash
# Instal dependensi PHP
composer install

# Instal dependensi Node
npm install
```

### 3. Konfigurasi Environment
```bash
# Salin fail environment
cp .env.example .env

# Edit konfigurasi pangkalan data
nano .env
```

Konfigurasi minimum dalam `.env`:
```env
APP_NAME="e-Khairat Masjid"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e_khairat
DB_USERNAME=root
DB_PASSWORD=password

# Konfigurasi AffanPay
AFFANPAY_MERCHANT_ID=your_merchant_id
AFFANPAY_SECRET_KEY=your_secret_key
AFFANPAY_MODE=sandbox

# Konfigurasi Mel
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_password
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Setup Pangkalan Data
```bash
# Migrasi & Seeder
php artisan migrate --seed

# Data demo (pilihan)
php artisan db:seed --class=DemoDataSeeder
```

### 6. Build Aset Frontend
```bash
npm run build
```

### 7. Jalankan Aplikasi
```bash
# Untuk pembangunan
php artisan serve

# Atau gunakan Laravel Herd/Valet
```

### 8. Akses Sistem
- **Panel Admin:** [http://localhost:8000/admin](http://localhost:8000/admin)
- **Panel Ahli:** [http://localhost:8000/member](http://localhost:8000/member)

### Kredensial Default
```
Admin:
  Email: admin@ekhairat.test
  Password: password

Ahli Demo:
  Email: ahli@ekhairat.test
  Password: password
```

---

## 💳 Konfigurasi Payment Gateway

### AffanPay Setup

1. **Daftar Akaun AffanPay:**
   - Lawati [AffanPay](https://www.affanpay.com)
   - Daftar akaun merchant
   - Dapatkan Merchant ID & Secret Key

2. **Konfigurasi dalam `.env`:**
```env
AFFANPAY_MERCHANT_ID="MID-XXXXXXXX"
AFFANPAY_SECRET_KEY="sk-xxxxxxxxxxxxxxxx"
AFFANPAY_MODE="sandbox" # Tukar ke "production" apabila live
```

3. **Webhook URL (Production):**
```
https://andamemasjid.com/api/webhook/affanpay
```

### Status Pembayaran
- ✅ `success` - Pembayaran berjaya
- ❌ `failed` - Pembayaran gagal
- ⏳ `pending` - Menunggu pengesahan

---

## 🗄️ Struktur Pangkalan Data

### Jadual Utama
```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│   members       │     │   dependents    │     │   fees          │
├─────────────────┤     ├─────────────────┤     ├─────────────────┤
│ id              │────<│ member_id       │     │ id              │
│ name            │     │ name            │     │ member_id       │
│ ic_number       │     │ ic_number       │     │ amount          │
│ phone           │     │ relationship    │     │ due_date        │
│ email           │     │ status          │     │ status          │
│ address         │     └─────────────────┘     │ paid_at         │
│ status          │                             │ payment_method  │
│ created_at      │                             └─────────────────┘
└─────────────────┘                                      │
       │                                                 │
       │                  ┌─────────────────┐           │
       │                  │   payments      │           │
       └──────────────────│─────────────────│───────────┘
                          │ id              │
                          │ member_id       │
                          │ fee_id          │
                          │ amount          │
                          │ method          │
                          │ reference       │
                          │ receipt_path    │
                          │ status          │
                          └─────────────────┘
```

---

## 👤 Peranan Pengguna

### 1. Super Admin
- Akses penuh ke semua modul
- Pengurusan pengguna sistem
- Konfigurasi sistem
- Audit trail

### 2. Pentadbir Masjid
- Pengurusan ahli & tanggungan
- Pengurusan yuran & bayaran
- Penjanaan laporan
- Penghantaran notis

### 3. Ahli Kariah
- Pendaftaran & kemaskini profil
- Pembayaran yuran
- Muat turun resit
- Semakan status

---

## 📦 Modul Sistem

### Struktur Direktori
```
app/
├── Filament/
│   └── Resources/
│       ├── MemberResource/
│       ├── FeeResource/
│       ├── PaymentResource/
│       └── ReportResource/
├── Http/
│   └── Controllers/
│       ├── Admin/
│       └── Member/
├── Models/
│   ├── Member.php
│   ├── Dependent.php
│   ├── Fee.php
│   └── Payment.php
└── Services/
    ├── PaymentGateway/
    └── NotificationService/
```

---

## 🗺️ Roadmap

### Fasa 1 (Semasa) ✅
- [x] Pendaftaran ahli & tanggungan
- [x] Pengurusan yuran asas
- [x] Dashboard admin
- [x] Resit digital

### Fasa 2 (Akan Datang) 🚧
- [ ] SMS notification
- [ ] Auto-debit tahunan
- [ ] Mobile app (Flutter)
- [ ] QR code untuk semakan status

### Fasa 3 (Perancangan) 💡
- [ ] Integrasi dengan e-MASJID
- [ ] Multi-masjid support
- [ ] Sistem claims kematian
- [ ] Blockchain untuk audit trail

---

## 🤝 Menyumbang

Kami mengalu-alukan sumbangan dari komuniti! Sila ikuti langkah berikut:

1. **Fork** repositori ini
2. Cipta **branch** untuk fitur anda (`git checkout -b feature/AmazingFeature`)
3. **Commit** perubahan anda (`git commit -m 'Add some AmazingFeature'`)
4. **Push** ke branch (`git push origin feature/AmazingFeature`)
5. Buka **Pull Request**

### Panduan Kod
- Ikuti [PSR-12](https://www.php-fig.org/psr/psr-12/)
- Tulis komentar dalam dwibahasa (BM/EN)
- Sertakan ujian untuk fitur baru

---

## 👥 Pasukan Pembangun

<div align="center">

| Peranan | Nama | GitHub |
|---------|------|--------|
| Lead Developer | Maui Sabily | [@username](https://github.com/mauisabily) |
| UI/UX Designer | Claude Design | [@username](https://github.com/username) |
| Database Admin | OpenClaw | [@username](https://github.com/username) |

</div>

---

## 📄 Lesen

Projek ini dilesenkan di bawah **MIT License**. Sila lihat fail [LICENSE](LICENSE) untuk maklumat lanjut.

```
MIT License

Copyright (c) 2024 e-Khairat Masjid

Permission is hereby granted, free of charge, to any person...
```

---

## 🆘 Sokongan

### Dokumentasi
- [Wiki Projek](https://github.com/username/e-khairat/wiki)
- [Panduan Pengguna](https://github.com/username/e-khairat/docs)
- [API Documentation](https://github.com/username/e-khairat/api)

### Bantuan
- **Email:** support@ekhairat.test
- **Issue:** [GitHub Issues](https://github.com/username/e-khairat/issues)
- **Telegram:** [@eKhairatSupport](https://t.me/eKhairatSupport)

### Changelog
Lihat [CHANGELOG.md](CHANGELOG.md) untuk rekod perubahan versi.

---

<div align="center">

### Dibangunkan dengan ❤️ untuk Komuniti Masjid Malaysia

**[Bantu kami dengan ⭐ repositori ini]**

[⬆ Kembali ke atas](#-sistem-e-khairat-kematian-masjid)
