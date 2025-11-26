# 🚗 Smart Parking System – Laravel

Smart Parking System adalah aplikasi manajemen parkir berbasis web menggunakan **Laravel** dengan fitur monitoring slot parkir, transaksi parkir, serta dashboard analitik.

Project ini cocok untuk:
- Portfolio Laravel
- Mini SaaS parking
- Sistem parkir kampus/mall/kantor

---

## ✨ Fitur

### 👑 Admin
- Dashboard statistik + grafik
- Manajemen slot parkir
- Riwayat transaksi + filter tanggal & status
- Statistik jumlah kendaraan
- Laporan pendapatan

### 👮 Officer
- Check-in kendaraan
- Check-out kendaraan
- Update status slot parkir

### 🚗 User
- Melihat status parkiran
- Riwayat parkir pribadi
- Booking slot parkir (optional)

---

## 🛠️ Teknologi

| Teknologi | Digunakan |
|---------|---------|
| Laravel | Backend |
| Laravel Breeze | Auth System |
| Tailwind CSS | UI |
| ChartJS | Grafik Dashboard |
| MySQL | Database |
| Alpine.js | Interaksi UI |

---

## 📦 Instalasi

### 1. Clone project

```bash
git clone https://github.com/username/smart-parking-laravel.git
cd smart-parking-laravel

composer install
npm install
npm run dev

cp .env.example .env

DB_DATABASE=smart_parking
DB_USERNAME=root
DB_PASSWORD=

php artisan key:generate

php artisan migrate --seed

