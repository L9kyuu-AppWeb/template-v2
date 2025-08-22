# Template-v2

**Template-v2** adalah template aplikasi web berbasis **AdminLTE 3** yang telah dimodifikasi untuk memudahkan pembangunan sistem dashboard. Template ini sudah mendukung:

- Login dan autentikasi pengguna
- Manajemen role
- Halaman CRUD: tabel, tambah, edit data
- CAPTCHA untuk keamanan login

Template ini cocok digunakan sebagai dasar untuk aplikasi internal, sistem manajemen data, atau dashboard admin.

---

## Fitur

- **Login & Autentikasi**: Sistem login sederhana dengan validasi pengguna.  
- **CAPTCHA**: Keamanan tambahan untuk halaman login.  
- **Manajemen Role**: Mengatur hak akses pengguna.  
- **CRUD Data**: Halaman tabel, tambah, dan edit data.  
- **AdminLTE 3 Modifikasi**: Tampilan modern dan responsif.  

---

## Struktur Folder

```
template-v2/
├── dist/         # File CSS dan JS distribusi
├── includes/     # File helper, koneksi database
├── pages/        # Halaman tabel, tambah, edit
├── plugins/      # Plugin tambahan
├── .user.ini     # Konfigurasi PHP
├── captcha.php   # File CAPTCHA
├── index.php     # Halaman utama/dashboard
└── masuk.php     # Halaman login
```

---

## Instalasi

1. Clone repository:

```bash
git clone https://github.com/L9kyuu-AppWeb/template-v2.git
```

2. Masuk ke direktori proyek:

```bash
cd template-v2
```

3. Konfigurasi database di `includes/config.php`:

```php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nama_database";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
```

4. Jalankan proyek di server lokal:

```
http://localhost/template-v2/
```

---

## Penggunaan

1. **Login**  
   Masuk menggunakan akun yang sudah tersedia di database.

2. **Manajemen Role**  
   Akses menu role untuk mengatur hak akses pengguna.

3. **CRUD Data**  
   - Halaman tabel untuk melihat data  
   - Halaman tambah untuk menambahkan data baru  
   - Halaman edit untuk mengubah data

---

## Teknologi

- PHP 7.x / 8.x  
- MySQL / MariaDB  
- AdminLTE 3 (dimodifikasi)  
- HTML, CSS, JavaScript

---

## Lisensi

Template-v2 bersifat open-source. Anda bebas memodifikasi dan menggunakannya sesuai kebutuhan proyek.

---

## Screenshot

*(Opsional: tambahkan beberapa screenshot dashboard, tabel, dan form CRUD untuk dokumentasi visual)*

