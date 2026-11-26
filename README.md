# Lab9Web – Aplikasi PHP Modular

Nama : Shafa Nisrina
kelas : I251D
Nim : 312510360

## 1. Deskripsi Project

Lab9Web merupakan aplikasi praktikum Pemrograman Web yang dikembangkan menggunakan PHP dan MySQL. Project ini merupakan pengembangan dari aplikasi CRUD praktikum sebelumnya dengan menerapkan konsep modularisasi program, function, template, dan routing.

Aplikasi ini digunakan untuk mengelola data barang elektronik, seperti menampilkan, menambahkan, mengubah, dan menghapus data barang.

## 2. Tujuan Praktikum

- Memahami konsep modularisasi program PHP.
- Menggunakan include, require, dan require_once.
- Membuat template header dan footer yang digunakan bersama.
- Membuat function PHP dengan parameter dan nilai kembalian.
- Menyusun struktur direktori aplikasi secara modular.
- Menerapkan routing menggunakan parameter URL.
- Mengintegrasikan modularisasi dengan aplikasi CRUD database.

## 3. Kebutuhan Perangkat

- XAMPP sebagai web server lokal.
- PHP.
- MySQL atau MariaDB.
- Visual Studio Code.
- Browser Google Chrome atau browser lainnya.

## 4. Struktur Direktori

Project disusun dengan memisahkan file berdasarkan fungsi dan tanggung jawabnya agar kode program lebih terstruktur.

```text
Lab9Web_PHP_Modular/
├── index.php
├── config/
│   └── database.php
├── helpers/
│   └── functions.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   ├── profil.php
│   ├── kontak.php
│   └── 404.php
├── modules/
│   ├── user/
│   └── barang/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
└── gambar/
```

**Hasil struktur folder project:**

![Struktur Folder Project](screenshots/struktur_folder.png)

## 5. Daftar Halaman dan Routing

| Halaman | URL |
|---|---|
| Dashboard | `index.php` |
| Data Barang | `index.php?page=barang/list` |
| Tambah Barang | `index.php?page=barang/add` |
| Ubah Barang | `index.php?page=barang/edit` |
| Hapus Barang | `index.php?page=barang/delete` |
| Profil | `index.php?page=profil` |
| Kontak | `index.php?page=kontak` |

Router menggunakan daftar halaman yang diizinkan (whitelist) untuk membatasi halaman yang dapat diakses.

**Implementasi routing pada index.php:**

![Kode Routing](screenshots/routing.png)

**Hasil tampilan Dashboard:**

![Tampilan Dashboard](screenshots/dashboard.png)

## 6. Function PHP

Function yang digunakan dalam project:

1. `formatRupiah()` – mengubah angka menjadi format mata uang Rupiah.
2. `hitungDiskon()` – menghitung nilai diskon.
3. `validasiEmail()` – memeriksa format email.
4. `ringkasTeks()` – membatasi panjang teks.
5. `e()` – melakukan escaping teks HTML.
6. `konversiCelciusKeFahrenheit()` – mengonversi suhu Celsius ke Fahrenheit.
7. `tentukanStatusNilai()` – menentukan predikat berdasarkan nilai.
8. `hitungTotal()` – menghitung total belanja berdasarkan harga dan jumlah.

Function tersebut dikumpulkan dalam file `helpers/functions.php` agar dapat digunakan kembali oleh halaman lain.

**Kode function PHP:**

![Kode Function PHP](screenshots/functions.png)

**Hasil pengujian function pada halaman Profil:**

![Hasil Function](screenshots/hasil%20functions.png)

## 7. Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Letakkan folder project di dalam direktori `htdocs`.
3. Buat atau gunakan database `latihan1`.
4. Pastikan tabel `data_barang` sudah tersedia.
5. Sesuaikan konfigurasi database pada `config/database.php`.
6. Buka browser.
7. Akses alamat berikut:

`http://localhost/Lab9Web_PHP_Modular/`

## 8. Langkah Praktikum

- Membuat struktur direktori aplikasi PHP modular.
- Memisahkan konfigurasi database ke dalam file tersendiri.
- Membuat template header dan footer.
- Membuat library function PHP.
- Menerapkan routing dengan parameter URL.
- Membuat halaman 404 untuk halaman yang tidak tersedia.
- Memindahkan fitur CRUD ke dalam modul barang.
- Menguji fitur tambah, ubah, dan hapus data barang.
- Menguji function dan navigasi halaman.

**Hasil pembuatan template header dan footer:**

![Template Header dan Footer](screenshots/template.png)

**Hasil halaman Data Barang:**

![Tampilan Data Barang](screenshots/data_barang.png)

**Hasil form Tambah dan Ubah Barang:**

![Form Tambah dan Ubah Barang](screenshots/tambah_edit%20.png)

## 9. Hasil Pengujian

Pengujian dilakukan pada beberapa bagian aplikasi, yaitu:

- Dashboard berhasil ditampilkan.
- Halaman Profil dan Kontak berhasil dibuka.
- Format harga Rupiah berhasil ditampilkan.
- Function konversi suhu menghasilkan 86°F untuk 30°C.
- Function penentuan status nilai menghasilkan predikat B untuk nilai 80.
- Function hitung total menghasilkan Rp 300.000 untuk dua barang seharga Rp 150.000.
- Routing halaman berhasil dijalankan.
- Halaman 404 tampil ketika mengakses halaman yang tidak terdaftar.
- Fitur CRUD data barang telah diuji.

**Hasil tampilan halaman Profil:**

![Halaman Profil](screenshots/profil.png)

**Hasil tampilan halaman Kontak:**

![Halaman Kontak](screenshots/kontak.png)

**Hasil pengujian halaman 404:**

![Halaman 404](screenshots/halaman_404.png)

**Hasil pengujian CRUD:**

![Pengujian CRUD tambah](screenshots/CRUD_tambah.png)
![Pengujian CRUD edit](screenshots/CRUD_edit.png)
![Pengujian CRUD hapus](screenshots/CRUD_hapus.png)

## 10. Kendala dan Penyelesaian

Selama proses praktikum, terdapat beberapa penyesuaian pada struktur file dan pemanggilan halaman setelah aplikasi dipisahkan menjadi beberapa modul.

Penyelesaian dilakukan dengan menggunakan `require_once`, `__DIR__`, dan routing berbasis whitelist agar pemanggilan file lebih terstruktur.

Penyesuaian path juga dilakukan pada file CSS, koneksi database, dan modul barang agar aplikasi dapat berjalan sesuai struktur direktori yang baru.

## 11. Kesimpulan

Melalui praktikum ini, konsep modularisasi program PHP dapat diterapkan pada aplikasi CRUD yang telah dibuat sebelumnya. Pemisahan file berdasarkan tanggung jawabnya membuat kode lebih terstruktur, mudah dipahami, dan lebih mudah dikembangkan.

Project ini juga menerapkan penggunaan function, template bersama, routing, serta integrasi database menggunakan MySQLi.