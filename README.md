# 🎫 TickTrack - Sistem Manajemen Tiket Support

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=flat-square&logo=vue.js)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

## 📖 Apa itu TickTrack?

**TickTrack** adalah sistem manajemen tiket support (helpdesk ticketing system) yang membantu organisasi mengelola permintaan bantuan, keluhan, dan pertanyaan dari pengguna secara terstruktur dan efisien.

### 🎯 Untuk Apa TickTrack Digunakan?

TickTrack dirancang untuk:
- **Mengelola permintaan support** dari pengguna secara terpusat
- **Melacak status tiket** dari awal hingga selesai
- **Meningkatkan komunikasi** antara user dan support team
- **Memprioritaskan masalah** berdasarkan tingkat urgensi
- **Menganalisis performa** support team dengan statistik dan laporan

### 💼 Siapa yang Menggunakan?

**Pengguna (User):**
- Membuat tiket untuk melaporkan masalah atau meminta bantuan
- Melacak status tiket mereka
- Berkomunikasi dengan support team
- Menerima notifikasi update

**Admin/Support Team:**
- Mengelola semua tiket yang masuk
- Mengubah status dan prioritas tiket
- Assign tiket ke staff yang tepat
- Membalas dan menyelesaikan tiket
- Melihat laporan dan statistik

## ✨ Fitur Utama

### 🎫 Manajemen Tiket
- ✅ Buat tiket dengan kategori
- ✅ Status tracking (Open, In Progress, Resolved, Closed)
- ✅ Prioritas (Low, Medium, High, Urgent)
- ✅ Assign tiket ke admin
- ✅ Sistem reply untuk komunikasi
- ✅ Kode tiket unik (TKT-XXXXXX)
- ✅ Search dan filter tiket

### 👥 Manajemen Pengguna
- ✅ Registrasi dan login user
- ✅ Role management (Admin & User)
- ✅ CRUD pengguna
- ✅ Status aktif/nonaktif
- ✅ Profile management
- ✅ Upload avatar

### 📂 Manajemen Kategori
- ✅ CRUD kategori tiket
- ✅ Color coding untuk identifikasi
- ✅ Toggle status aktif/nonaktif

### 🔔 Notifikasi
- ✅ Notifikasi real-time untuk update tiket
- ✅ Badge unread count
- ✅ Mark as read/unread
- ✅ Hapus notifikasi

### 📊 Dashboard & Laporan
- ✅ Statistik tiket (total, open, in progress, resolved, closed)
- ✅ Daftar tiket terbaru
- ✅ My tickets & assigned tickets
- ✅ Laporan untuk admin

## 🏗️ Teknologi

**Backend:**
- Laravel 11.x
- Laravel Sanctum (API Authentication)
- SQLite Database

**Frontend:**
- Vue.js 3.x
- Pinia (State Management)
- Vue Router
- Tailwind CSS
- Feather Icons
- Axios

## 💡 Contoh Penggunaan

### 1. IT Helpdesk Perusahaan
Karyawan membuat tiket untuk masalah IT (laptop rusak, software error), IT team mengelola dan menyelesaikan tiket.

### 2. Customer Support E-commerce
Customer membuat tiket untuk komplain produk atau pertanyaan pengiriman, CS team merespon dan menyelesaikan masalah.

### 3. Technical Support Software
User melaporkan bug atau meminta fitur baru, development team prioritas dan assign tiket.

### 4. Facility Management
Karyawan melaporkan kerusakan fasilitas (AC rusak, lampu mati), maintenance team menangani perbaikan.

## 🚀 Instalasi

### Backend Setup

```bash
# Masuk ke folder backend
cd be-ticktrack

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Start server
php artisan serve
```

### Frontend Setup

```bash
# Masuk ke folder frontend
cd fe-ticktrack

# Install dependencies
npm install

# Start development server
npm run dev
```

## 📝 Default Credentials

Setelah menjalankan seeder, gunakan kredensial berikut:

**Admin:**
- Email: `admin@ticktrack.com`
- Password: `password`

## 🔒 Security Features

- ✅ Password hashing dengan bcrypt
- ✅ API authentication dengan Laravel Sanctum
- ✅ Middleware protection (auth & admin)
- ✅ CORS configuration
- ✅ Rate limiting (10 tickets per minute)
- ✅ Prevent self-deletion/deactivation

## 📊 Database Schema

**Tables:**
- `users` - User accounts
- `tickets` - Support tickets
- `ticket_replies` - Replies pada tiket
- `categories` - Kategori tiket
- `notifications` - User notifications
- `personal_access_tokens` - API tokens

## 🎨 Screenshots

*(Tambahkan screenshots aplikasi di sini)*

## 🔮 Future Enhancements

- [ ] Email notifications
- [ ] File attachments
- [ ] SLA management
- [ ] Knowledge base
- [ ] Live chat
- [ ] Multi-language support
- [ ] Advanced analytics
- [ ] Export reports (PDF/Excel)
- [ ] Mobile app

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini.

---

<p align="center">Made with ❤️ for better customer support experience</p>
