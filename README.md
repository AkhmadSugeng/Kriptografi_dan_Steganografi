# Identitas Mahasiswa

- Nama: Akhmad Sugeng Saputro
- NIM: 240401010142
- Kelas: IF505
- Program Studi: PJJ Informatika

Untuk Mata Kuliah Kroptografi & Steganografi_Informatika_Universitas Siber Asia

---

# Sistem Pengelolaan Data Mahasiswa (Mahasiswa.ID)

Aplikasi web sederhana untuk simulasi **Create, Read, Update, dan Delete (CRUD)** data mahasiswa pada database MySQL dengan menerapkan konsep **kriptografi simetris Stream XOR**. Proyek ini dibuat untuk memenuhi tugas mata kuliah **Kriptografi dan Steganografi**.

Aplikasi dibangun menggunakan PHP Native, MySQL, HTML, CSS, dan Bootstrap 5. Sistem juga menyediakan fitur login dan logout administrator.

---

## Tujuan Pembuatan

Tujuan aplikasi ini adalah memberikan simulasi penerapan kriptografi simetris Stream XOR pada proses pengelolaan data mahasiswa di database MySQL. Melalui aplikasi ini, pengguna dapat memahami hubungan antara operasi CRUD, proses enkripsi sebelum penyimpanan, penyimpanan ciphertext, dan proses dekripsi ketika data perlu ditampilkan kembali.

---

## 1. Fitur Aplikasi

- **Login dan Logout** administrator.
- **Dashboard** untuk menampilkan ringkasan jumlah data mahasiswa.
- **Create**: menambahkan data mahasiswa.
- **Read**: melihat daftar data mahasiswa.
- **Update**: mengubah data mahasiswa.
- **Delete**: menghapus data mahasiswa.
- **Enkripsi Stream XOR**: NIM, nama, dan alamat dienkripsi sebelum disimpan ke database.
- **Dekripsi**: data dikembalikan ke bentuk aslinya ketika ditampilkan atau diedit melalui aplikasi.
- Menggunakan PDO prepared statements, password hashing, session, dan token CSRF sebagai pengamanan dasar aplikasi.

## 2. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| ![PHP Native](https://img.shields.io/badge/PHP-Native-777BB4?logo=php&logoColor=white)| Bahasa pemrograman dan proses aplikasi |
| ![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white) | Menyimpan akun administrator dan data mahasiswa |
| ![HTML5](https://img.shields.io/badge/HTML5-Markup-E34F26?logo=html5&logoColor=white) | Struktur halaman web |
| ![CSS3](https://img.shields.io/badge/CSS3-Stylesheet-1572B6?logo=css3&logoColor=white) | Mengatur tampilan aplikasi |
| ![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white) | Membantu membuat tampilan responsif |
| XAMPP | Menjalankan Apache dan MySQL di komputer lokal |


## 3. Struktur Folder dan File

```text
sistem-pengelolaan-mahasiswa/
├── assets/
│   └── style.css
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── navbar.php
├── config.php
├── login.php
├── logout.php
├── index.php
├── create.php
├── edit.php
├── delete.php
├── database.sql
└── README.md
```

**Keterangan file utama:**

- `config.php`: konfigurasi koneksi database dan kunci simulasi XOR.
- `includes/functions.php`: fungsi pendukung, autentikasi, token CSRF, serta fungsi enkripsi dan dekripsi XOR.
- `login.php`: halaman dan proses login administrator.
- `logout.php`: proses logout.
- `index.php`: dashboard dan daftar data mahasiswa.
- `create.php`: proses penambahan data mahasiswa.
- `edit.php`: proses perubahan data mahasiswa.
- `delete.php`: proses penghapusan data mahasiswa.
- `database.sql`: dump SQL untuk membuat database, tabel, dan akun demo.
- `assets/style.css`: aturan tampilan aplikasi.

## 4. Akun Login Demo

Gunakan akun berikut setelah database berhasil diimpor:

| Informasi | Nilai |
|---|---|
| Username | `admin` |
| Password | `admin123` |

Akun tersebut merupakan akun demonstrasi untuk menjalankan aplikasi secara lokal. Jangan menggunakan kredensial demo untuk layanan yang dipublikasikan ke internet.

## 5. Persyaratan Menjalankan Aplikasi

Pastikan komputer sudah memiliki:

1. Windows atau sistem operasi lain yang mendukung XAMPP.
2. XAMPP dengan Apache dan MySQL/MariaDB.
3. PHP 8.0 atau lebih baru.
4. Ekstensi PHP PDO dan PDO MySQL aktif.
5. Browser seperti Google Chrome, Microsoft Edge, atau Firefox.
6. Koneksi internet untuk memuat Bootstrap dari CDN pada halaman login.

## 6. Panduan Instalasi dan Menjalankan Aplikasi

### Langkah 1 — Siapkan source code

1. Unduh repository dari GitHub/GitLab atau ekstrak file ZIP proyek.
2. Pastikan folder proyek bernama `Sistem Pengelolaan Data Mahasiswa`.
3. Pindahkan folder tersebut ke direktori `htdocs` XAMPP. Contoh:

```text
C:\xampp\htdocs\Sistem Pengelolaan Data Mahasiswa
```

### Langkah 2 — Jalankan Apache dan MySQL

1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada Apache.
3. Klik **Start** pada MySQL.
4. Pastikan keduanya berjalan.

### Langkah 3 — Import dump database MySQL

1. Buka browser dan akses `http://localhost/phpmyadmin`.
2. Pilih menu **Import**.
3. Klik **Choose File** dan pilih file `database.sql` dari folder proyek.
4. Biarkan format file sebagai SQL.
5. Klik **Import** atau **Go** di bagian bawah halaman.
6. Setelah berhasil, database bernama `db_mahasiswa_xor` akan dibuat bersama tabel `users` dan `mahasiswa` serta akun administrator demo.

File `database.sql` adalah dump database yang disertakan untuk kebutuhan pengumpulan tugas. Tidak perlu membuat database atau tabel secara manual sebelum mengimpornya.

### Langkah 4 — Periksa konfigurasi database

Buka file `config.php` menggunakan editor kode, lalu sesuaikan konfigurasi berikut dengan pengaturan MySQL di komputer:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_mahasiswa_xor');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Pada instalasi XAMPP standar, username MySQL biasanya `root` dan password biasanya kosong. Jika konfigurasi MySQL di komputer berbeda, sesuaikan nilainya.

File yang sama juga memuat `XOR_SECRET_KEY`. Untuk demonstrasi lokal, gunakan kunci yang tersedia pada source code. Jika kunci diubah setelah data terenkripsi tersimpan, data lama tidak dapat didekripsi menggunakan kunci baru. Jangan mengganti kunci di tengah pengujian data yang sudah tersimpan.

### Langkah 5 — Buka aplikasi

Buka alamat berikut di browser:

```text
http://localhost/Sistem Pengelolaan Data Mahasiswa/login.php
```

Masuk menggunakan akun demo:

```text
Username: admin
Password: admin123
```

Setelah berhasil login, dashboard akan terbuka. Coba tambahkan data mahasiswa, lihat daftar data, ubah data, dan hapus data untuk menguji proses CRUD.

### Langkah 6 — Periksa hasil enkripsi di MySQL

1. Buka phpMyAdmin.
2. Pilih database `db_mahasiswa_xor`.
3. Buka tabel `mahasiswa`.
4. Periksa kolom `nim`, `nama`, dan `alamat`.
5. Nilai yang tersimpan di database berupa ciphertext yang telah di-Base64, bukan teks asli.
6. Saat data dilihat melalui aplikasi, aplikasi melakukan dekripsi agar informasi dapat dibaca kembali.

## 7. Penjelasan Implementasi Stream XOR

Stream XOR merupakan teknik kriptografi simetris yang menggabungkan plaintext dengan keystream menggunakan operasi XOR per byte. Pada operasi ini, plaintext dan keystream menghasilkan ciphertext. Jika ciphertext di-XOR kembali dengan keystream yang sama, plaintext dapat diperoleh kembali.

Pada aplikasi ini, proses demonstrasi dilakukan sebagai berikut:

1. Ketika data mahasiswa dikirim untuk disimpan, aplikasi membuat **nonce acak 16 byte**.
2. Aplikasi membangkitkan keystream per blok menggunakan HMAC-SHA256 dengan masukan nonce dan counter blok serta kunci simulasi.
3. Setiap bagian plaintext digabungkan dengan keystream menggunakan operator XOR (`^`).
4. Nonce digabungkan dengan ciphertext, kemudian hasilnya diubah ke format Base64 agar dapat disimpan sebagai teks di MySQL.
5. Ketika data dibaca, aplikasi melakukan Base64 decode, memisahkan nonce dan ciphertext, lalu membangkitkan kembali keystream yang sama.
6. Ciphertext di-XOR dengan keystream tersebut untuk mendapatkan plaintext.

### Ilustrasi alur enkripsi

```text
Data mahasiswa (Plaintext)
          |
          v
Buat nonce acak dan bangkitkan keystream
          |
          v
Plaintext XOR Keystream
          |
          v
Ciphertext + nonce
          |
          v
Base64 encoding
          |
          v
Simpan ke database MySQL
```

### Ilustrasi alur dekripsi

```text
Ambil ciphertext dari database MySQL
          |
          v
Base64 decoding
          |
          v
Pisahkan nonce dan ciphertext
          |
          v
Bangkitkan kembali keystream
          |
          v
Ciphertext XOR Keystream
          |
          v
Plaintext ditampilkan pada aplikasi
```

Fungsi implementasi berada di `includes/functions.php`, yaitu:

- `xor_encrypt()`: mengenkripsi plaintext menjadi ciphertext.
- `xor_decrypt()`: mendekripsi ciphertext menjadi plaintext.

Kunci demonstrasi disimpan pada konstanta `XOR_SECRET_KEY` di `config.php`. Kunci yang sama diperlukan agar proses dekripsi dapat mengembalikan data asli.

## 8. Penjelasan CRUD dan Enkripsi

| Proses | Keterangan |
|---|---|
| Create | Data NIM, nama, dan alamat dienkripsi terlebih dahulu sebelum dimasukkan ke tabel `mahasiswa`. |
| Read | Data terenkripsi diambil dari MySQL, didekripsi, kemudian ditampilkan dalam halaman aplikasi. |
| Update | Data baru dienkripsi sebelum memperbarui nilai yang tersimpan di database. |
| Delete | Data mahasiswa yang dipilih dihapus dari tabel database. |

Dengan demikian, proses CRUD tetap dapat dilakukan seperti aplikasi pengelolaan data biasa, sedangkan nilai data mahasiswa yang tersimpan pada database berada dalam bentuk ciphertext.

## 9. Dump Database MySQL

Dump database disertakan pada file:

```text
database.sql
```

File tersebut berisi perintah SQL untuk:

- Membuat database `db_mahasiswa_xor`.
- Membuat tabel `users` untuk menyimpan akun administrator.
- Membuat tabel `mahasiswa` untuk menyimpan data mahasiswa.
- Memasukkan akun administrator demo.

Untuk menjalankan dump, ikuti **Langkah 3 — Import dump database MySQL** di atas.


## 10. Catatan Keamanan dan Batasan

Aplikasi ini dibuat untuk **simulasi dan pembelajaran konsep Stream XOR**, bukan untuk melindungi data sensitif pada penggunaan produksi. Rangkaian keystream HMAC-SHA256 dalam proyek ini merupakan konstruksi demonstrasi dan belum diaudit sebagai sistem enkripsi siap produksi. Implementasi ini juga tidak menyediakan autentikasi integritas ciphertext.

Untuk aplikasi nyata, gunakan algoritma enkripsi terautentikasi yang telah teruji melalui pustaka tepercaya, seperti AES-GCM atau ChaCha20-Poly1305, serta pengelolaan kunci yang aman. Jangan memakai data pribadi sungguhan saat mempresentasikan atau menguji proyek ini.
