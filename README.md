# Admin Panel Pariwisata

Admin panel modern untuk mengelola data pariwisata menggunakan Laravel 11 dengan UI dinamis, responsif, dan user-friendly.

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- Database (SQLite default / Supabase PostgreSQL)

### Installation

```bash
# Clone/extract project
cd admin_panel

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Create storage link
php artisan storage:link

# Run migrations & seed
php artisan migrate:fresh --seed

# Build assets
npm run build

# Start server
php artisan serve
```

## 🔑 Login Credentials

| Email | Password | Role |
|-------|----------|------|
| superadmin@pariwisata.com | password | Super Admin |
| admin@pariwisata.com | password | Admin |

## 🔧 Konfigurasi Supabase (Opsional)

Jika ingin menggunakan Supabase PostgreSQL:

### 1. Buat Project Supabase
1. Buka [supabase.com](https://supabase.com) dan login/daftar
2. Klik "New Project"
3. Isi nama project dan password database
4. Tunggu project selesai dibuat (1-2 menit)

### 2. Dapatkan Connection String
1. Di dashboard Supabase, buka **Settings** → **Database**
2. Scroll ke **Connection string** → pilih **URI**
3. Copy connection string

### 3. Update .env
Edit file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=db.xxxxxxxxxxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your-database-password
```

### 4. Jalankan Migrasi
```bash
php artisan migrate:fresh --seed
```

## 📁 Struktur Project

```
app/
├── Http/Controllers/
│   ├── DashboardController.php     # Dashboard + statistik
│   ├── DestinationController.php   # CRUD destinasi + DataTables
│   ├── CategoryController.php      # CRUD kategori
│   ├── GalleryController.php       # Upload & manage foto
│   ├── FacilityController.php      # CRUD fasilitas
│   ├── ReviewController.php        # Moderasi review
│   └── UserController.php          # Manajemen user
├── Models/
│   ├── Destination.php             # Model destinasi wisata
│   ├── Category.php                # Kategori wisata
│   ├── Gallery.php                 # Galeri foto
│   ├── Facility.php                # Fasilitas
│   ├── Review.php                  # Review pengunjung
│   └── Visitor.php                 # Tracking pengunjung
└── ...

resources/views/
├── layouts/
│   ├── admin.blade.php             # Layout utama
│   └── partials/
│       ├── sidebar.blade.php       # Sidebar navigation
│       └── navbar.blade.php        # Top navbar
├── dashboard.blade.php             # Halaman dashboard
├── destinations/                   # CRUD destinasi
├── categories/                     # CRUD kategori
├── galleries/                      # Galeri foto
├── facilities/                     # CRUD fasilitas
├── reviews/                        # Moderasi review
└── users/                          # Manajemen user
```

## ✨ Fitur

### Dashboard
- 6 statistik cards dengan counter animation
- 3 charts interaktif (Line, Doughnut, Bar)
- Aktivitas terbaru
- Quick actions

### Destinasi Wisata
- DataTables dengan server-side processing
- Filter by kategori, status, rating
- Bulk actions (delete, activate, deactivate)
- Multi-step form dengan:
  - Peta interaktif Leaflet.js
  - Upload foto dengan drag & drop
  - Pilih fasilitas

### Kategori
- Grid/card view
- Icon picker (Font Awesome)
- Color picker

### Galeri
- Masonry grid layout
- Lightbox viewer
- Filter by destinasi

### Review
- Moderasi dashboard dengan tabs
- Approve/reject workflow
- Bulk actions

### User Management
- CRUD dengan role-based access
- Avatar upload
- Spatie Permission integration

### UI/UX
- Dark mode toggle
- Responsive design
- Smooth animations
- Toast notifications
- SweetAlert2 confirmations

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Tailwind CSS, Alpine.js
- **Charts**: Chart.js
- **Tables**: Yajra DataTables
- **Maps**: Leaflet.js
- **Alerts**: SweetAlert2
- **Auth**: Laravel Breeze
- **Permissions**: Spatie Laravel-Permission
- **Images**: Intervention Image

## 📝 License

MIT License
