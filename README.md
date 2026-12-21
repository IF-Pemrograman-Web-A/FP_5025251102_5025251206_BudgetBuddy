# Anggota Kelompok

| Nama | NRP |
| --- | --- |
| Muhammad Ludaka Firdaus | 5025251102 |
| Rexa Matutu Harsaputra | 5025251206 |

<br>

# Deskripsi Aplikasi

## Fitur Utama
* Mencatat pemasukan dan pengeluaran
* Mengelompokkan transaksi berdasarkan kategori
* Melihat grafik, saldo dan ringkasan keuangan
* Memfilter transaksi berdasarkan tanggal atau kategori
* Mengedit atau menghapus transaksi

## Tahapan Pengguna

1. Untuk dapat menggunakan layanan yang tersedia, pengguna harus membuat akun terlebih dahulu.
2. Setelah mendaftar, pengguna dapat memasukkan jumlah dompet/rekening tempat mereka menyimpan uang.
3. Untuk setiap transaksi, wajib memiliki catatan, wallet dan kategori.
4. Setiap transaksi, grafik akan di-update berdasarkan jumlah pengeluaran transaksi tersebut.

<br>

# ERD 

![ERD Diagram](docs/ERD.svg)

<br>

# Endpoint

| Endpoint | Fungsi |
| --- | --- |
| /index.php (Guest Mode) | Menampilkan fitur dan layanan yang ditawarkan oleh BudgetBuddy |
| /index.php (User Mode) | Menampilkan ringkasan mengenai saldo bulan ini, total saldo, pemasukan dan pengeluaran bulan ini, serta hal lain yang dapat dibaca oleh user secara sekilas tanpa mengunjungi halaman lain |
| /sign-in.php | Menampilkan formulir untuk user memasukkan kredensial mereka yang telah didaftarkan |
| /sign-up.php | Menampilkan formulir yang meminta mereka untuk memasukkan kredensial yang akan mereka gunakan untuk login dan hal lain ke depannya |
| /transactions.php | Menampilkan formulir untuk user menambahkan transaksi dan memuat daftar transaksi sebelumnya yang ditambahkan oleh user dan bisa diedit |
| /wallets.php | Menampilkan formulir untuk menambah wallet dengan initial value 0 untuk user dan daftar wallet yang dimiliki oleh user |
| /reports.php | Menampilkan data ringkasan secara komprehensif mengenai saldo dan transaksi yang dilakukan oleh user dan user dapat memfilter transaksi yang mereka lakukan berdasarkan tanggal, tipe, kategori, dan wallet |

<br>

# Testing
| **No** | **Fitur** | **Hasil yang diharapkan** | **Hasil sebenarnya** |
| --- | --- | --- | --- |
| 1 | Registrasi (Sign-up) | Pengguna dapat membuat akun baru | Berhasil |
| 2 | Sign-in (Login) & Sign-out (Logout) | Pengguna dapat masuk dan keluar aplikasi | Berhasil |
| 3 | Dashboard user | Menampilkan ringkasan keuangan pengguna | Berhasil |
| 4 | Manajemen transaksi | User dapat menambah, melihat, mengubah, dan menghapus transaksi | Berhasil |
| 5 | Upload bukti transaksi | User dapat mengunggah foto bukti transaksi | Berhasil |
| 6 | Manajemen wallet | User dapat mengelola wallet | Berhasil |
| 7 | Manajemen kategori | User dapat mengelola kategori pemasukan dan pengeluaran | Berhasil |
| 8 | Laporan keuangan | Sistem menampilkan laporan berdasarkan data transaksi | Berhasil |

<br>

# Attachments

## AI Usage

**Kaka:**
- https://claude.ai/share/655178ad-b8a8-4dd9-9cc7-54f42b18eec5

Dari saya, penggunaan AI sendiri ditekankan kepada bagaimana membuat direktori file atau foldering yang baik supaya mudah dibaca oleh rekan saya. Kemudian membantu untuk membuat mekanisme CRUD user yang cukup mudah, dari register, login menggunakan JWT, dan retrieve user data serta menanyakan atribut apa saja yang diperlukan pada user jika ada tabel seperti transaksi, wallet, dll. Saya juga menggunakan AI untuk melakukan debugging masalah CRUD yang tidak terbatas hanya user, tetapi juga table lain khususnya saat akan menampilkannya ke user menggunakan JavaScript (penggunaan await api dan semacamnya).

**Rexa:**
- https://share.gemini.google/jIztm7iUFgnX

penggunaan AI yang saya terapkan di project ini mencakup hampir seluruh pengerjaan yang saya lakukan mulai dari cara-cara untuk mendesign seperti pembuatan warna gradasi pada header, kemudian pembuatan struktur halaman dashboard, wallet, transactions, dan reports, lalu saya juga menggunakan AI untuk mengatasi masalah pada website yang tidak sinkron dengan rekan saya.

## Laporan BudgetBuddy

[Link to Laporan BudgetBuddy](docs/Laporan%20BudgetBuddy.pdf)

## Video Demo
https://drive.google.com/file/d/1wdziBKjxqhe90r1NeoGb_6F8Pkf6-cky/view?usp=sharing
