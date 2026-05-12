# 📚 SIM Sekolah API

> **Sistem Informasi Manajemen Sekolah** – REST API berbasis Laravel untuk mengelola data siswa, guru, dan kelas. Dilengkapi autentikasi Sanctum, upload foto, dan response API yang terstruktur.

---

## 🚀 Fitur Utama

- 🔐 **Autentikasi & Otorisasi** – Register, Login, Logout, dan Proteksi Route dengan Laravel Sanctum.
- 👩‍🎓 **Manajemen Siswa** – CRUD data siswa, termasuk upload foto profil.
- 👨‍🏫 **Manajemen Guru** – Kelola data guru beserta relasi ke user (akun login).
- 🏫 **Manajemen Kelas** – Atur kelas, tetapkan wali kelas, dan lihat daftar siswa per kelas.
- 📁 **Upload File** – Simpan foto siswa ke storage lokal (disk `public`).
- 📦 **Response JSON Standar** – Menggunakan API Resources untuk output yang seragam.
- 🧪 **Testing Lengkap** – Unit test (Service layer) dan Integration test (API endpoint).
- 🧩 **Service Layer Pattern** – Business logic terpisah dari controller untuk kode yang bersih dan mudah diuji.

---

## 🧱 Tech Stack

| Teknologi | Deskripsi |
|-----------|-----------|
| **Laravel 10/11** | Framework PHP Backend |
| **Sanctum** | API Token Authentication |
| **MySQL / SQLite** | Database (production/testing) |
| **PHPUnit** | Testing framework |
| **Postman** | API client & dokumentasi interaktif |

---

## 📂 Struktur Proyek (Pattern & Architecture)

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php        # Autentikasi (register, login, logout, me)
│   │       ├── SiswaController.php       # Request/response siswa
│   │       ├── GuruController.php        # Request/response guru
│   │       └── KelasController.php       # Request/response kelas
│   └── Resources/
│       ├── SiswaResource.php             # Transformasi data siswa
│       ├── GuruResource.php
│       └── KelasResource.php
├── Models/
│   ├── User.php                         # Model user (default, ditambah HasApiTokens)
│   ├── Siswa.php
│   ├── Guru.php
│   └── Kelas.php
├── Services/                            # Business logic layer
│   ├── SiswaService.php
│   ├── GuruService.php
│   └── KelasService.php
└── ...
```

**Keunggulan Service Layer:**
- Controller sangat ramping, cukup validasi input dan pemanggilan service.
- Logic bisnis tidak terikat HTTP, mudah dipakai ulang di Command, Job, atau Controller lain.
- Testing unit pada service lebih mandiri tanpa harus menjalankan HTTP request.

---

## 🛠️ Instalasi & Persiapan

### 1. Clone Repository

```bash
git clone <url-repo>
cd sim-sekolah
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Atur koneksi database di `.env` (misal MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Menjalankan Migrasi dan Seeder (Opsional)

Pastikan database sudah dibuat, lalu:

```bash
php artisan migrate --seed   # jika ada seeder
```

### 6. Link Storage (Wajib untuk akses foto)

```bash
php artisan storage:link
```

Folder `public/storage` akan terhubung ke `storage/app/public`. Semua file upload (foto siswa) bisa diakses secara publik.

### 7. Menjalankan Server

```bash
php artisan serve
```

Aplikasi berjalan di `http://localhost:8000`.

---

## 🔐 Autentikasi

API menggunakan **Laravel Sanctum** dengan token berbasis `Bearer`. Setelah login atau register, Anda akan mendapatkan token yang harus dilampirkan di header untuk mengakses endpoint yang diproteksi.

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST   | `/api/register` | Registrasi admin baru |
| POST   | `/api/login`    | Login, mendapatkan token |
| POST   | `/api/logout`   | Logout (menghapus token) |
| GET    | `/api/me`       | Profil pengguna yang sedang login |

**Contoh pemanggilan:**

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@sekolah.id",
  "password": "rahasia123"
}
```

**Response:**

```json
{
  "user": {
    "id": 1,
    "name": "Admin Sekolah",
    "email": "admin@sekolah.id"
  },
  "token": "1|rFh7..."
}
```

Simpan token, lalu gunakan di header setiap request selanjutnya:

```
Authorization: Bearer 1|rFh7...
```

---

## 📡 API Endpoints

### 👩‍🎓 Siswa

| Method | Endpoint | Protected | Deskripsi |
|--------|----------|-----------|-----------|
| GET    | `/api/siswa` | ✅ | List semua siswa |
| POST   | `/api/siswa` | ✅ | Tambah siswa (bisa multipart) |
| GET    | `/api/siswa/{id}` | ✅ | Detail satu siswa |
| PUT    | `/api/siswa/{id}` | ✅ | Update data siswa |
| DELETE | `/api/siswa/{id}` | ✅ | Hapus siswa |

**Body `POST /api/siswa` (JSON):**

```json
{
  "nis": "2024001",
  "nama": "Budi Santoso",
  "kelas_id": 1,
  "alamat": "Jl. Melati No.12"
}
```

**Upload foto (multipart/form-data):**
Tambahkan field `foto` dengan tipe file (gambar). Format yang didukung: `jpeg, png, jpg`.

### 👨‍🏫 Guru

| Method | Endpoint | Protected | Deskripsi |
|--------|----------|-----------|-----------|
| GET    | `/api/guru` | ✅ | List semua guru |
| POST   | `/api/guru` | ✅ | Tambah guru |
| GET    | `/api/guru/{id}` | ✅ | Detail guru |
| PUT    | `/api/guru/{id}` | ✅ | Update guru |
| DELETE | `/api/guru/{id}` | ✅ | Hapus guru |

**Body `POST /api/guru`:**

```json
{
  "nip": "199001012020011001",
  "nama": "Drs. Ahmad Fauzi",
  "mapel": "Matematika",
  "telepon": "081234567890",
  "user_id": null
}
```

### 🏫 Kelas

| Method | Endpoint | Protected | Deskripsi |
|--------|----------|-----------|-----------|
| GET    | `/api/kelas` | ✅ | List semua kelas |
| POST   | `/api/kelas` | ✅ | Tambah kelas |
| GET    | `/api/kelas/{id}` | ✅ | Detail kelas (termasuk wali & siswa) |
| PUT    | `/api/kelas/{id}` | ✅ | Update kelas (atur wali) |
| DELETE | `/api/kelas/{id}` | ✅ | Hapus kelas |

**Body `POST /api/kelas`:**

```json
{
  "nama": "X IPA 1",
  "wali_kelas_id": null
}
```

---

## 🧪 Testing

Proyek dilengkapi dengan **Unit Test** dan **Integration Test** yang mencakup seluruh service dan endpoint.

### Menjalankan Test

```bash
php artisan test
```

### Struktur Test

```
tests/
├── Unit/
│   └── Services/
│       ├── SiswaServiceTest.php
│       ├── GuruServiceTest.php
│       └── KelasServiceTest.php
└── Feature/
    └── Api/
        ├── AuthTest.php
        ├── SiswaTest.php
        ├── GuruTest.php
        └── KelasTest.php
```

- **Unit test** menguji business logic di layer Service (tanpa HTTP).
- **Feature test** mensimulasikan HTTP request ke endpoint API, termasuk skenario autentikasi, upload file, dan validasi.

### Konfigurasi Testing

File `phpunit.xml` sudah diatur untuk menggunakan database SQLite in-memory agar cepat dan terisolasi:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

---

## 📬 Postman Collection

Untuk memudahkan eksplorasi API, gunakan koleksi Postman yang sudah disediakan:  
`SIM_Sekolah.postman_collection.json`

**Cara impor:**
1. Buka Postman → **Import**.
2. Pilih file koleksi.
3. Sesuaikan variabel `base_url` (default `http://localhost:8000/api`).
4. Gunakan request `Auth/Register` atau `Auth/Login`, token akan otomatis disimpan ke variabel.

---

## 📝 Catatan Penting

- Pastikan Anda telah menjalankan `php artisan storage:link` agar foto siswa dapat diakses secara publik.
- Gunakan model binding Laravel sehingga data otomatis diambil melalui dependency injection di service.
- Semua validasi dilakukan di controller, namun bisa dipindahkan ke **Form Request** untuk lebih rapi.
- Untuk lingkungan production, jangan lupa mengatur `APP_ENV=production`, `APP_DEBUG=false`, dan ganti driver queue/session sesuai kebutuhan.

---

## 🧑‍💻 Kontributor

Proyek ini dibuat sebagai bagian dari kegiatan BSNP backend developer test.

---

## 📄 Lisensi

Dikembangkan untuk keperluan internal/demo. Silakan gunakan sesuai kebutuhan.