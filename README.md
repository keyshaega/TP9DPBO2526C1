# TP9 DPBO 2025/2026 C1 - Sistem Manajemen Rekrutmen

## Janji

Saya Keysha Ega Magani dengan NIM 2507925 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Deskripsi Program

**HRDesk** merupakan aplikasi web sederhana yang digunakan untuk membantu pengelolaan data rekrutmen karyawan. Aplikasi ini dibuat menggunakan **PHP Native, MySQL, HTML, dan CSS** dengan menerapkan arsitektur **Model-View-Presenter (MVP)** sesuai materi Modul 10 Praktikum DPBO.

Aplikasi memiliki dua modul utama, yaitu:
1. **Data Kandidat** : Mengelola informasi kandidat yang melamar pekerjaan.
2. **Data Lowongan** : Mengelola informasi lowongan pekerjaan yang tersedia.

Kedua modul memiliki fitur CRUD (Create, Read, Update, Delete) sehingga pengguna dapat menambahkan, melihat, mengubah, dan menghapus data.

## Konsep OOP dan Arsitektur MVP

Program ini menerapkan konsep **Object-Oriented Programming (OOP)** dengan menggunakan arsitektur **Model-View-Presenter (MVP)**.

MVP merupakan architecture pattern yang memisahkan aplikasi menjadi tiga komponen utama, yaitu Model, View, dan Presenter. Pemisahan ini bertujuan agar setiap komponen memiliki tanggung jawab masing-masing sehingga kode lebih terstruktur dan mudah dikembangkan.

### 1. Model

Model bertanggung jawab dalam mengelola data dan berkomunikasi dengan database.

Implementasi pada program:
- Mengelola koneksi database menggunakan PDO.
- Menjalankan query SQL untuk mengambil, menambahkan, mengubah, dan menghapus data.
- Menggunakan prepared statement pada operasi Create, Update, dan Delete serta pengambilan data berdasarkan ID.
- Memetakan hasil query database menjadi objek Entity.

Class yang digunakan:
- `DB` : Mengatur koneksi database.
- `Kandidat` : Menyimpan atribut data kandidat.
- `Lowongan` : Menyimpan atribut data lowongan.
- `TabelKandidat` : Mengelola operasi database untuk data kandidat.
- `TabelLowongan` : Mengelola operasi database untuk data lowongan.

### 2. View

View bertanggung jawab untuk menampilkan antarmuka kepada pengguna.

Implementasi pada program menggunakan pendekatan **Strict Passive View**, yaitu View dibuat pasif dan tidak berhubungan langsung dengan Model maupun Entity.

Karakteristik View pada program:
- Tidak melakukan akses langsung terhadap database.
- Tidak memanggil atau mengenal class Model maupun Entity.
- Tidak menggunakan `foreach` untuk mengolah data.
- Tidak menggunakan `count()` untuk menghitung jumlah data.
- Hanya membaca template HTML dan mengganti placeholder dengan data yang sudah disiapkan Presenter.

Class yang digunakan:
- `ViewKandidat` : Mengatur tampilan data dan form kandidat.
- `ViewLowongan` : Mengatur tampilan data dan form lowongan.

Interface yang digunakan:
- `KontrakView`
- `KontrakLowonganView`

Template HTML:
- `kandidat_list.html`
- `kandidat_form.html`
- `lowongan_list.html`
- `lowongan_form.html`

Contoh placeholder yang digunakan:
- `{{TABLE_ROWS}}` : Digunakan untuk menampilkan baris tabel.
- `{{TOTAL_DATA}}` : Digunakan untuk menampilkan jumlah data.
- `{{JUDUL}}` : Digunakan untuk menampilkan judul halaman atau form.

### 3. Presenter

Presenter menjadi penghubung antara Model dan View. Presenter bertanggung jawab dalam mengatur alur program, menjalankan business logic, melakukan validasi, serta menyiapkan data sebelum dikirimkan ke View.

Implementasi pada program:
- Mengambil data dari Model.
- Menghitung jumlah data menggunakan `count()`.
- Merakit baris tabel dalam bentuk HTML.
- Menyiapkan data untuk form tambah dan ubah.
- Melakukan validasi input pengguna.
- Memanggil method Model untuk menjalankan operasi CRUD.
- Mengirimkan hasil pengolahan data kepada View.

Class yang digunakan:
- `PresenterKandidat` : Mengatur seluruh proses pengelolaan data kandidat.
- `PresenterLowongan` : Mengatur seluruh proses pengelolaan data lowongan.

Interface yang digunakan:
- `KontrakPresenter`
- `KontrakLowonganPresenter`

### 4. Hubungan Antar Komponen MVP

Struktur komunikasi antar komponen pada program:

```text
                  USER
                    |
                    v
                  VIEW
             (Input & Tampilan)
                    |
                    v
                PRESENTER
          (Business Logic & Validasi)
                    |
                    v
                  MODEL
             (Pengelolaan Data)
                    |
                    v
                 DATABASE
                    |
                    v
                  MODEL
                    |
                    v
                PRESENTER
            (Pengolahan Data)
                    |
                    v
                  VIEW
              (Render HTML)
                    |
                    v
                 USER
```

Dalam implementasinya, komunikasi antar komponen menggunakan interface sebagai kontrak. Dengan demikian, Presenter tidak bergantung langsung pada detail implementasi Model maupun View.

### 5. Penerapan Strict Passive View

Sesuai Modul 10, program menerapkan pendekatan **Strict Passive View**.

Penerapannya dapat dilihat dari pembagian tanggung jawab berikut:

| Komponen | Tanggung Jawab |
|---|---|
| Model | Mengambil dan mengelola data dari database. |
| Presenter | Mengolah data, menghitung jumlah data, melakukan validasi, dan menyusun baris tabel. |
| View | Membaca template HTML dan mengganti placeholder. |

Contohnya, ketika pengguna membuka halaman daftar kandidat:
1. Presenter meminta seluruh data kandidat kepada Model.
2. Model mengambil data dari database dan mengembalikannya dalam bentuk objek.
3. Presenter menghitung jumlah kandidat dan menyusun baris tabel.
4. Presenter mengirimkan hasil tersebut kepada View.
5. View mengganti placeholder `{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}` pada template HTML.
6. Hasil akhirnya ditampilkan kepada pengguna.

Dengan pendekatan ini, View tidak perlu mengetahui bagaimana data diperoleh maupun bagaimana data tersebut diolah.

## Fitur Program

### 1. Data Kandidat

Program menyediakan pengelolaan data kandidat dengan atribut:
- ID
- Nama
- Posisi yang dilamar
- Domisili
- Skor tes
- Pengalaman kerja (tahun)

Fitur yang tersedia:
- **Create** : Menambahkan data kandidat baru.
- **Read** : Menampilkan seluruh data kandidat dalam bentuk tabel.
- **Update** : Mengubah data kandidat dengan form yang otomatis terisi data sebelumnya (*prefill*).
- **Delete** : Menghapus data kandidat dengan konfirmasi.

Data kandidat ditampilkan berdasarkan urutan skor tes tertinggi.

Data awal yang tersedia:
- Raka Pratama
- Nadia Kusuma
- Sinta Maharani
- Dimas Nugroho
- Bagas Setiawan

### 2. Data Lowongan

Program juga menyediakan pengelolaan data lowongan pekerjaan dengan atribut:
- ID
- Nama posisi
- Departemen
- Deskripsi pekerjaan
- Status lowongan

Fitur yang tersedia:
- **Create** : Menambahkan lowongan pekerjaan baru.
- **Read** : Menampilkan seluruh data lowongan dalam bentuk tabel.
- **Update** : Mengubah informasi lowongan dengan form yang otomatis terisi data sebelumnya.
- **Delete** : Menghapus data lowongan dengan konfirmasi.

Status lowongan terdiri dari:
- Dibuka
- Ditutup

Data awal yang tersedia:
- Backend Developer
- UI/UX Designer
- Data Analyst

### 3. Validasi dan Error Handling

Program menerapkan validasi input pada bagian Presenter sebelum data diteruskan ke Model.

Validasi yang diterapkan pada data kandidat:
- Nama tidak boleh kosong.
- Posisi tidak boleh kosong.
- Domisili tidak boleh kosong.
- Skor tes harus berada pada rentang 0–100.
- Pengalaman kerja tidak boleh bernilai negatif.
- ID harus valid ketika melakukan perubahan atau penghapusan data.

Validasi yang diterapkan pada data lowongan:
- Nama posisi tidak boleh kosong.
- Departemen tidak boleh kosong.
- Deskripsi pekerjaan tidak boleh kosong.
- Status hanya boleh bernilai `Dibuka` atau `Ditutup`.
- ID harus valid ketika melakukan perubahan atau penghapusan data.

Apabila input tidak sesuai, program akan menampilkan pesan kesalahan dan proses penyimpanan data tidak dilanjutkan.

## Struktur Class dan Interface

### 1. Modul Kandidat

```text
             KontrakModel
                   ^
                   |
              TabelKandidat
                   |
                   v
                Kandidat


            KontrakPresenter
                   ^
                   |
            PresenterKandidat
                   |
                   v
              KontrakView
                   ^
                   |
              ViewKandidat
```

### 2. Modul Lowongan

```text
         KontrakLowonganModel
                   ^
                   |
              TabelLowongan
                   |
                   v
                Lowongan


       KontrakLowonganPresenter
                   ^
                   |
            PresenterLowongan
                   |
                   v
          KontrakLowonganView
                   ^
                   |
              ViewLowongan
```

### 3. Interface yang Digunakan

**Model:**
- `KontrakModel` : Mendefinisikan method pengelolaan data kandidat.
- `KontrakLowonganModel` : Mendefinisikan method pengelolaan data lowongan.

**View:**
- `KontrakView` : Mendefinisikan method untuk menampilkan daftar dan form kandidat.
- `KontrakLowonganView` : Mendefinisikan method untuk menampilkan daftar dan form lowongan.

**Presenter:**
- `KontrakPresenter` : Mendefinisikan method pengelolaan proses kandidat.
- `KontrakLowonganPresenter` : Mendefinisikan method pengelolaan proses lowongan.

Penggunaan interface berfungsi sebagai kontrak komunikasi antar komponen sehingga implementasi setiap komponen dapat dipisahkan.

## Alur Program

1. Pengguna membuka aplikasi melalui browser.
2. `index.php` menentukan modul yang akan dijalankan, yaitu kandidat atau lowongan.
3. Presenter menerima request dan menentukan proses yang akan dilakukan.
4. Jika terdapat input dari pengguna, Presenter melakukan validasi.
5. Presenter memanggil Model untuk mengambil atau mengubah data.
6. Model menjalankan query terhadap database.
7. Hasil pengolahan data dikembalikan kepada Presenter.
8. Presenter menyiapkan data yang akan ditampilkan.
9. View mengganti placeholder pada template HTML.
10. Hasil akhirnya ditampilkan kepada pengguna melalui browser.


## Struktur Folder

```text
TP9DPBO2526C1/
│
├── project/
│   ├── index.php
│   ├── config.php
│   │
│   ├── models/
│   │   ├── DB.php
│   │   ├── Kandidat.php
│   │   ├── Lowongan.php
│   │   ├── KontrakModel.php
│   │   ├── KontrakLowonganModel.php
│   │   ├── TabelKandidat.php
│   │   └── TabelLowongan.php
│   │
│   ├── presenters/
│   │   ├── KontrakPresenter.php
│   │   ├── KontrakLowonganPresenter.php
│   │   ├── PresenterKandidat.php
│   │   └── PresenterLowongan.php
│   │
│   ├── views/
│   │   ├── KontrakView.php
│   │   ├── KontrakLowonganView.php
│   │   ├── ViewKandidat.php
│   │   └── ViewLowongan.php
│   │
│   ├── template/
│   │   ├── kandidat_list.html
│   │   ├── kandidat_form.html
│   │   ├── lowongan_list.html
│   │   └── lowongan_form.html
│   │
│   └── assets/
│       └── style.css
│
├── dokumentasi/
│   └── PANDUAN_DOKUMENTASI.md
│
├── mvp_db.sql
└── README.md
```

## Kesimpulan

Melalui aplikasi HRDesk, konsep **Model-View-Presenter (MVP)** diterapkan dengan memisahkan pengelolaan data, tampilan, dan logika program ke dalam komponen yang berbeda.

Penerapan **Strict Passive View** membuat View hanya bertanggung jawab terhadap tampilan, sedangkan pengolahan data dan penyusunan informasi dilakukan oleh Presenter. Penggunaan interface juga membantu membentuk kontrak komunikasi antar komponen.

Dengan demikian, aplikasi ini menerapkan materi Modul 10 mengenai arsitektur MVP sekaligus mengimplementasikan fitur CRUD pada dua modul, yaitu Data Kandidat dan Data Lowongan.

