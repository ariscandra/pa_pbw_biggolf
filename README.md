<a name="top"></a>

<div align="center">

<img src="documentation/readme-screenshots/00-readme-banner.png" alt="Banner README Big Golf Driving Range (placeholder)" width="1100">

</div>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap_5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/Vue-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue" />
</p>

<h1 id="judul-utama">Big Golf Driving Range — Situs Web Profil Perusahaan</h1>

Repositori ini memuat dokumentasi resmi pengembangan situs web profil perusahaan **Big Golf Driving Range** di Samarinda untuk kebutuhan Proyek Akhir PBW. Implementasi disusun dengan pendekatan PHP native berbasis MVC, MySQL sebagai basis data, Bootstrap 5 untuk antarmuka responsif, serta Vue pada komponen interaktif tertentu.

---

## Daftar Isi

- [Daftar Isi](#daftar-isi)
- [Deskripsi Situs Web](#deskripsi-situs-web)
- [Kunjungi Website Big Golf](#kunjungi-website-big-golf)
- [Profil Mitra](#profil-mitra)
- [Profil Kelompok](#profil-kelompok)
- [Peta Laman Dan Arsitektur Informasi](#peta-laman-dan-arsitektur-informasi)
- [Fitur Utama Situs](#fitur-utama-situs)
- [Struktur Proyek](#struktur-proyek)
- [Cuplikan Antarmuka Situs](#cuplikan-antarmuka-situs)
- [Verifikasi Kesesuaian Instruksi Proyek Akhir](#verifikasi-kesesuaian-instruksi-proyek-akhir)

---

## Deskripsi Situs Web

Situs web ini dirancang sebagai media informasi publik Big Golf Driving Range, mencakup profil mitra, rincian fasilitas, dokumentasi visual, lokasi, kanal komunikasi, serta ulasan pengunjung. Struktur penyajian diprioritaskan agar ringkas, mudah dipindai, dan tetap informatif pada perangkat desktop maupun seluler.

Dalam konteks instruksi proyek PBW, komponen *detail wisata* direalisasikan melalui pemetaan multi-laman, yaitu **Tentang**, **Fasilitas**, **Galeri**, serta **Lokasi dan Kontak**. Pendekatan ini dipilih agar setiap kelompok informasi memiliki ruang penjelasan yang lebih jelas dan tidak menumpuk pada satu halaman panjang.

---

## Kunjungi Website Big Golf

Jika Anda ingin melihat pengalaman lengkapnya secara langsung, kunjungi website resmi Big Golf di:

<p align="center">
  <a href="https://big-golf.site">
    <img src="public/assets/img/logo/logo_navbar.png" alt="Logo Big Golf" height="36" />
    <img src="https://img.shields.io/badge/Kunjungi%20Website-big--golf.site-1f6f4a?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Kunjungi website Big Golf di big-golf.site" />
  </a>
</p>

Website ini dirancang agar pengunjung dapat memahami layanan Big Golf dengan cepat melalui alur yang ringkas: mulai dari pengenalan profil, fasilitas dan galeri, hingga lokasi-kontak serta ulasan pengunjung. Untuk pembaca repositori, kunjungan langsung ke situs akan memberi gambaran paling jelas tentang kualitas implementasi antarmuka, struktur informasi, dan pengalaman pengguna yang dibangun dalam proyek ini.

---

## Profil Mitra

**Big Golf Driving Range** merupakan mitra studi kasus pada proyek ini. Berdasarkan wawancara pada **1 April 2026** dengan **Desi Aprilia (Supervisor Big Golf)**, lokasi ini berdiri sejak 1993 dan dikenal sebagai driving range pertama di Samarinda.

Big Golf berlokasi di Jl. Teuku Umar No.17, Karang Anyar, Sungai Kunjang, Samarinda, Kalimantan Timur. Dalam operasionalnya, Big Golf berfungsi sebagai tempat latihan sebelum pemain melanjutkan permainan di lapangan golf penuh, dengan kapasitas aktif 10 bay serta dukungan caddy untuk aspek keamanan area sekitar.

Situs web ini disusun untuk menjawab kebutuhan informasi publik yang paling sering dicari pengunjung: profil dan konteks layanan, rincian fasilitas, dokumentasi visual lokasi, serta kanal komunikasi resmi pengelola.

---

## Profil Kelompok

| NIM | Nama | Kelas |
|:---:|:---:|:---:|
| 2409116087 | Mohamad Ariel Saputra D Loi | Sistem Informasi C 2024 |
| 2409116088 | Aris Candra Muzaffar | Sistem Informasi C 2024 |
| 2409116106 | Muhammad Arifin Alqi. Ab | Sistem Informasi C 2024 |
| 2409116107 | Dimas Aji Mukti | Sistem Informasi C 2024 |

---

## Peta Laman Dan Arsitektur Informasi

| Kelompok laman | URL | Peran informasi |
|---|---|---|
| Publik | `/` | Ringkasan awal situs dan navigasi utama |
| Publik | `/tentang` | Profil mitra, konteks layanan, dan narasi perkembangan |
| Publik | `/fasilitas` | Paket bermain, fasilitas pendukung, dan informasi kunjungan |
| Publik | `/galeri` | Dokumentasi visual lokasi dan aktivitas |
| Publik | `/lokasi-kontak` | Peta, alamat, serta kanal komunikasi |
| Publik | `/ulasan` | Ulasan pengunjung yang ditampilkan setelah moderasi |
| Admin | `/login.php` | Titik masuk autentikasi admin |
| Admin | `/admin/dashboard` | Dashboard pengelolaan dan moderasi data ulasan |

---

## Fitur Utama Situs

| Fitur | Uraian |
|---|---|
| Profil Mitra | Menyajikan identitas Big Golf, posisi layanan, dan konteks informasi publik |
| Informasi Layanan | Menyediakan rincian fasilitas, paket, dan informasi kunjungan |
| Dokumentasi Visual | Menyajikan galeri untuk memperkuat representasi kondisi lokasi |
| Informasi Lokasi Dan Kontak | Menyediakan peta, alamat, dan jalur komunikasi pengelola |
| Ulasan Publik Dan Moderasi Admin | Mendukung pengiriman ulasan serta pengelolaan konten pada panel admin |
| Arsitektur MVC | Menjaga pemisahan tanggung jawab kode model, view, dan controller |

---

## Struktur Proyek

<details>
<summary><b>Struktur Folder Inti (Ringkas)</b></summary>

```text
big-golf/
├── config/                    # bootstrap, router, dan konfigurasi aplikasi
├── controllers/               # pengendali alur request per laman/modul
├── models/                    # akses dan logika data
├── views/                     # template tampilan (publik, admin, partial, error)
├── public/                    # web root (entry point, aset publik, aksi form)
├── sql/                       # skema dan data awal basis data
├── assets/                    # sumber aset desain (logo/foto)
├── documentation/
│   └── readme-screenshots/    # inventori dan placeholder cuplikan README
├── koneksi.php                # koneksi basis data terpisah sesuai instruksi proyek
└── README.md                  # dokumentasi utama proyek Big Golf
```

</details>

---

## Cuplikan Antarmuka Situs

<h3 id="cuplikan-01">1. Beranda</h3>

<div align="center">

<img src="documentation/readme-screenshots/01-beranda.png" alt="Screenshot laman Beranda Big Golf (placeholder)" width="920">

</div>

*Laman Beranda menampilkan hero, navigasi utama, dan pengantar konteks situs.*

<h3 id="cuplikan-02">2. Tentang</h3>

<div align="center">

<img src="documentation/readme-screenshots/02-tentang.png" alt="Screenshot laman Tentang Big Golf (placeholder)" width="920">

</div>

*Laman Tentang menampilkan profil mitra serta ringkasan latar layanan Big Golf.*

<h3 id="cuplikan-03">3. Fasilitas</h3>

<div align="center">

<img src="documentation/readme-screenshots/03-fasilitas.png" alt="Screenshot laman Fasilitas Big Golf (placeholder)" width="920">

</div>

*Laman Fasilitas menampilkan paket bermain, fasilitas pendukung, dan informasi kunjungan.*

<h3 id="cuplikan-04">4. Galeri</h3>

<div align="center">

<img src="documentation/readme-screenshots/04-galeri.png" alt="Screenshot laman Galeri Big Golf (placeholder)" width="920">

</div>

*Laman Galeri menampilkan dokumentasi visual lokasi sebagai pendukung informasi tekstual.*

<h3 id="cuplikan-05">5. Lokasi Dan Kontak</h3>

<div align="center">

<img src="documentation/readme-screenshots/05-lokasi-kontak.png" alt="Screenshot laman Lokasi dan Kontak Big Golf (placeholder)" width="920">

</div>

*Laman Lokasi dan Kontak menampilkan peta, alamat, dan kanal komunikasi resmi mitra.*

<h3 id="cuplikan-06">6. Ulasan</h3>

<div align="center">

<img src="documentation/readme-screenshots/06-ulasan.png" alt="Screenshot laman Ulasan Big Golf (placeholder)" width="920">

</div>

*Laman Ulasan menampilkan umpan balik pengunjung yang telah melalui proses moderasi.*

<h3 id="cuplikan-07">7. Login Admin</h3>

<div align="center">

<img src="documentation/readme-screenshots/07-login-admin.png" alt="Screenshot laman Login Admin Big Golf (placeholder)" width="920">

</div>

*Laman Login Admin menampilkan formulir autentikasi untuk membatasi akses panel administrasi.*

<h3 id="cuplikan-08">8. Dashboard Admin</h3>

<div align="center">

<img src="documentation/readme-screenshots/08-admin-dashboard.png" alt="Screenshot laman Dashboard Admin Big Golf (placeholder)" width="920">

</div>

*Laman Dashboard Admin menampilkan antarmuka pengelolaan data ulasan dan proses moderasi konten.*

---

## Verifikasi Kesesuaian Instruksi Proyek Akhir

| Poin instruksi PA | Implementasi pada repo/situs |
|---|---|
| Berfokus pada objek pariwisata Samarinda | Studi kasus mitra: Big Golf Driving Range (Samarinda) |
| Memuat beranda | Tersedia laman publik `/` |
| Memuat detail wisata | Dipetakan ke `/tentang`, `/fasilitas`, `/galeri`, dan `/lokasi-kontak` |
| Memuat CRUD sederhana | Pengelolaan data ulasan tersedia melalui alur publik dan moderasi admin |
| Menggunakan PHP dan MySQL | Basis implementasi backend dan data pada proyek ini |
| Menggunakan koneksi terpisah (`koneksi.php`) | Struktur koneksi dipisahkan sesuai ketentuan arsitektur |
| Menggunakan session dan autentikasi admin | Akses admin melalui `/login.php` dan panel `/admin/dashboard` |
| Responsif dengan Bootstrap 5 dan interaktif dengan Vue | Digunakan pada antarmuka publik untuk konsistensi tampilan dan interaksi |
| Nilai tambah MVC | Struktur kode diorganisasi dengan pendekatan MVC dalam folder `big-golf/` |

---

<div align="center">

<img src="documentation/readme-screenshots/09-readme-footer.png" alt="Footer visual README Big Golf (placeholder)" width="1100">

</div>

> [!NOTE]
> Dokumen ini disusun sebagai ringkasan teknis dan bukti implementasi Proyek Akhir PBW untuk penilai, mitra, dan pembaca repositori.

<p align="center"><a href="#top">Kembali ke atas</a></p>
