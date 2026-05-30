# Sistem Pendaftaran Santri Multi-Step

Sistem pendaftaran santri untuk Algebra International Islamic Boarding School (IIBS) dengan fitur multi-step form dan admin panel.

## 🚀 Fitur

### Multi-Step Registration
- **Step 1**: Data Santri (nama, NIK, alamat, kontak, dll)
- **Step 2**: Data Orang Tua (ayah, ibu, wali)
- **Step 3**: Upload Dokumen (foto, akta kelahiran, KK, ijazah)
- **Final**: Konfirmasi dan submit

### Admin Panel
- Daftar pendaftar dengan pagination
- Filter berdasarkan status (draft, submitted, verified, rejected)
- Detail view dengan semua data pendaftar
- Download dokumen
- Verifikasi/Reject pendaftaran
- Statistik dashboard

### Status Flow
- `draft` - Data tersimpan tapi belum submit
- `submitted` - Sudah submit, menunggu verifikasi
- `verified` - Terverifikasi, diterima
- `rejected` - Ditolak dengan catatan

## 📋 Prasyarat

- PHP 8.1+
- MySQL/MariaDB
- Laravel 10+
- Web server (Apache/Nginx)

## 🛠️ Setup

### 1. Konfigurasi Database
```bash
# Copy .env.example ke .env
cp .env.example .env

# Edit konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Run Migration & Seeder
```bash
php artisan migrate --seed
```

### 5. Create Storage Link
```bash
php artisan storage:link
```

### 6. Compile Assets (Optional)
```bash
npm run build
```

## 🔐 Authentication

### Admin Login
- **URL**: `/login`
- **Email**: `admin@algebra-iibs.sch.id`
- **Password**: `admin123`

### Access Levels
- **Guest**: Bisa mengakses halaman pendaftaran
- **Admin**: Bisa mengakses panel administrasi setelah login

### Features
- Login dengan email dan password
- Remember me functionality
- Auto logout setelah session habis
- Redirect berdasarkan role (admin → dashboard, user → beranda)

## 📁 Struktur File

### Migration
- `database/migrations/2026_04_23_062454_create_registrations_table.php`
  - Tabel registrations dengan semua field yang diperlukan
  - Status tracking (draft, submitted, verified, rejected)
  - Document fields untuk upload

### Model
- `app/Models/Registration.php`
  - Fillable fields untuk mass assignment
  - Status constants dan helper methods
  - Casting untuk dates dan integers

### Controllers
- `app/Http/Controllers/RegistrationController.php`
  - Multi-step form handling
  - Session management untuk tracking
  - File upload ke storage
  
- `app/Http/Controllers/Admin/RegistrationController.php`
  - Admin dashboard
  - Filter dan pagination
  - Verify/Reject functionality
  - Document download

### Views
- `resources/views/registration/`
  - `step1.blade.php` - Form data santri
  - `step2.blade.php` - Form data orang tua
  - `step3.blade.php` - Upload dokumen
  - `confirm.blade.php` - Konfirmasi final
  - `success.blade.php` - Halaman sukses

- `resources/views/admin/registrations/`
  - `index.blade.php` - Daftar pendaftar
  - `show.blade.php` - Detail pendaftar

- `resources/views/layouts/app.blade.php`
  - Layout untuk registration forms
  - Bootstrap 5 + Font Awesome

### Routes
```php
// Registration Routes
Route::prefix('registration')->name('registration.')->group(function () {
    Route::get('/step1', [RegistrationController::class, 'showStep1']);
    Route::post('/step1', [RegistrationController::class, 'storeStep1']);
    Route::get('/step2', [RegistrationController::class, 'showStep2']);
    Route::post('/step2', [RegistrationController::class, 'storeStep2']);
    Route::get('/step3', [RegistrationController::class, 'showStep3']);
    Route::post('/step3', [RegistrationController::class, 'storeStep3']);
    Route::get('/confirm', [RegistrationController::class, 'confirm']);
    Route::post('/submit', [RegistrationController::class, 'submit']);
    Route::get('/success', [RegistrationController::class, 'success']);
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/registrations', [AdminRegistrationController::class, 'index']);
    Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show']);
    Route::get('/registrations/{registration}/download/{documentType}', [AdminRegistrationController::class, 'downloadDocument']);
    Route::post('/registrations/{registration}/verify', [AdminRegistrationController::class, 'verify']);
    Route::post('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject']);
});
```

## 🎯 Cara Penggunaan

### Pendaftaran Santri
1. Akses `/registration` atau klik "Daftar Sekarang"
2. **Step 1**: Isi data lengkap santri
3. **Step 2**: Isi data orang tua/wali
4. **Step 3**: Upload dokumen yang diperlukan
5. **Konfirmasi**: Review semua data
6. **Submit**: Final submit pendaftaran

### Admin Panel
1. Akses `/admin/registrations`
2. **Filter**: Gunakan filter status atau search
3. **Detail**: Klik icon mata untuk melihat detail
4. **Verify**: Klik checklist untuk verifikasi
5. **Reject**: Klik X untuk menolak dengan catatan
6. **Download**: Unduh dokumen yang diupload

## 📝 Validasi

### Step 1 - Data Santri
- Nama lengkap: required, max 255
- NIK: required, 16 digit, unique
- Tanggal lahir: required, date
- Jenis kelamin: required, L/P
- Alamat lengkap: required
- Email: required, email
- No. telepon: required, max 15
- Asal sekolah: required
- Tahun tamat: required, integer, min 1900

### Step 2 - Data Orang Tua
- Nama ayah/ibu: required, max 255
- NIK ayah/ibu: required, 16 digit
- Pekerjaan ayah/ibu: required
- No. telepon ayah/ibu: required
- Data wali: optional

### Step 3 - Dokumen
- Foto santri: required, image, max 2MB
- Akta kelahiran: required, file, max 2MB
- Kartu keluarga: required, file, max 2MB
- Ijazah: required, file, max 2MB
- Surat rekomendasi: optional, file, max 2MB

## 📁 File Upload

- Lokasi: `storage/app/public/documents/`
- Public access: `public/storage/documents/`
- Format: PDF, JPG, JPEG, PNG
- Max size: 2MB per file

## 🔧 Customization

### Menambah Field Baru
1. Edit migration file
2. Update model fillable
3. Add validation rules di controller
4. Update form views
5. Update admin views

### Mengubah Status
Edit di `app/Models/Registration.php`:
```php
const STATUS_NEW = 'new';
const STATUS_PROCESSING = 'processing';

public static function getStatuses()
{
    return [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_NEW => 'New',
        self::STATUS_PROCESSING => 'Processing',
        // ...
    ];
}
```

## 🐛 Troubleshooting

### Migration Error
```bash
# Check database connection
php artisan tinker
DB::connection()->getPdo();

# Force run migration
php artisan migrate --force
```

### Storage Link Issue
```bash
# Remove existing link
rm public/storage

# Create new link
php artisan storage:link
```

### Permission Issues
```bash
# Set proper permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## 📞 Support

Jika ada masalah atau pertanyaan:
- Check Laravel documentation
- Review error logs di `storage/logs/laravel.log`
- Contact development team

---

**Note**: Pastikan environment sudah di-configure dengan benar sebelum menjalankan aplikasi.
