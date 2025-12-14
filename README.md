# Nama : Fahmi Hakim
# Nim : G.211.23.0019
# Mata kuliah : Rekayasa Web

Berikut adalah dokumentasi tampilan antarmuka (User Interface) dan pengujian API menggunakan Postman untuk proyek ini.

## 1. Halaman Utama & Autentikasi
Bagian ini menampilkan visualisasi halaman-halaman utama website. Mencakup landing page sebelum login, form autentikasi untuk keamanan sistem, serta tampilan dashboard yang menyambut pengguna setelah berhasil masuk.

|  |  |
| :--- | :--- |
| **1. Home**<br>Halaman depan (Landing Page) aplikasi.<br>![Home](assets/home.png) | **2. Sebelum Login**<br>Tampilan menu navigasi sebelum user masuk.<br>![Sebelum Login](assets/sebelumlogin.png) |
| **3. Login**<br>Halaman form untuk masuk ke sistem.<br>![Login](assets/login.png) | **4. Dashboard**<br>Halaman utama setelah user berhasil login.<br>![Dashboard](assets/Dashboard.png) |
| **5. About**<br>Informasi mengenai aplikasi.<br>![About](assets/about.png) | **6. Contact**<br>Halaman informasi kontak.<br>![Contact](assets/contact.png) |

---

## 2. Manajemen Mahasiswa
Bagian ini berfungsi sebagai pusat pengelolaan data mahasiswa. Pengguna memiliki kontrol penuh untuk menambahkan data, melihat detail informasi, menyunting kesalahan input, serta menghapus data mahasiswa yang sudah tidak diperlukan

|  |  |
| :--- | :--- |
| **Daftar Mahasiswa**<br>Menampilkan tabel seluruh data mahasiswa.<br>![Daftar Mahasiswa](assets/daftarmahasiswa.png) | **Tambah Mahasiswa**<br>Form untuk input data mahasiswa baru.<br>![Tambah Mahasiswa](assets/tambahmahasiswa.png) |
| **Detail Mahasiswa**<br>Informasi lengkap dari satu mahasiswa.<br>![Detail Mahasiswa](assets/detailmahasiswa.png) | **Edit Mahasiswa**<br>Form untuk memperbarui data mahasiswa.<br>![Edit Mahasiswa](assets/editmahasiswa.png) |

---

## 3. Manajemen Posts
Dokumentasi ini memuat hasil validasi endpoint RESTful API menggunakan Postman. Bagian ini membuktikan bahwa sistem backend mampu menangani request HTTP (GET, POST, PUT, DELETE) serta autentikasi berbasis token dengan respons JSON yang valid

|  |  |
| :--- | :--- |
| **Daftar Posts**<br>Halaman index yang memuat list postingan.<br>![Daftar Posts](assets/posts.png) | **Tambah Post**<br>Form untuk membuat artikel baru.<br>![Tambah Post](assets/tambahposts.png) |
| **Detail Post**<br>Tampilan baca selengkapnya (Read More).<br>![Detail Post](assets/detailposts.png) | **Edit Post**<br>Form untuk menyunting artikel.<br>![Edit Post](assets/editposts.png) |

---

## 4. Pengujian API (Postman)
Uji coba autentikasi (Login) serta manipulasi data (CRUD) untuk memastikan logika sistem berjalan sesuai spesifikasi RESTful API

|  |  |
| :--- | :--- |
| **A. Login API**<br>Testing autentikasi untuk dapat token.<br>![Login API](assets/logindgpostman.png) | **B. Tambah Post API**<br>Testing endpoint Create (POST).<br>![Tambah API](assets/tambahdgpostman.png) |
| **C. Edit Post API**<br>Testing endpoint Update (PUT).<br>![Edit API](assets/editdgpostman.png) | **D. Hapus Post API**<br>Testing endpoint Delete (DELETE).<br>![Hapus API](assets/hapusdgpostman.png) |
