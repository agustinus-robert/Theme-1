# WordPress Theme

Tema WordPress dengan tampilan modern dan responsif yang dikembangkan menggunakan **Bootstrap** dan **jQuery**.

Tema ini dirancang untuk kebutuhan website perusahaan, dengan halaman Beranda, Tentang Kami, Pelatihan, Artikel, Aktivitas, dan Kontak.

## Teknologi

Tema ini dikembangkan menggunakan teknologi berikut:

- **WordPress** – Content Management System.
- **Bootstrap** – Framework CSS untuk membangun tampilan website yang responsif.
- **jQuery** – Library JavaScript untuk mendukung interaksi pada website.
- **PHP** – Bahasa pemrograman untuk pengembangan tema WordPress.
- **HTML5** – Struktur halaman website.
- **CSS3** – Styling dan penyesuaian tampilan website.
- **JavaScript** – Mendukung fungsionalitas interaktif.

## Persyaratan Sistem

Pastikan server memenuhi persyaratan berikut:

- WordPress versi **7.1 atau lebih baru**.
- PHP sesuai dengan persyaratan versi WordPress yang digunakan.
- MySQL atau MariaDB sesuai persyaratan WordPress.
- Web server Apache atau Nginx.

## Fitur Tema

- **Beranda** – Menampilkan informasi utama dan profil singkat perusahaan.
- **Tentang Kami** – Menampilkan profil perusahaan, visi, misi, dan informasi pendukung.
- **Pelatihan** – Menampilkan daftar program pelatihan, kategori, filter, dan pagination.
- **Artikel** – Menampilkan daftar artikel menggunakan WordPress Loop.
- **Aktivitas** – Menampilkan informasi dan dokumentasi aktivitas perusahaan.
- **Kontak** – Menampilkan informasi alamat, telepon, email, dan kontak perusahaan.
- **Navbar Responsif** – Navigasi website yang menyesuaikan tampilan desktop dan mobile.
- **Footer** – Menampilkan identitas perusahaan, sertifikasi, navigasi, kontak, dan media sosial.
- **Responsive Layout** – Tampilan website menyesuaikan berbagai ukuran layar menggunakan Bootstrap.

## Kontribusi Pengembangan

Pengembangan tema dilakukan secara mandiri dengan memanfaatkan AI sebagai alat bantu selama proses pengerjaan.

### Pengembangan Mandiri

- Pembuatan halaman sesuai gambar desain.
- Merancang struktur halaman dan navigasi.
- Menyusun struktur direktori tema WordPress.
- Mengembangkan template menggunakan PHP.
- Mengintegrasikan template dengan WordPress.
- Menentukan konten dan data yang ditampilkan.
- Menyesuaikan tampilan menggunakan Bootstrap.
- Melakukan integrasi, pengujian, dan penyesuaian tampilan website.

### Bantuan AI

AI digunakan untuk membantu beberapa proses pengembangan, antara lain:

- Memberikan referensi, dan mengkoreksi penulisan style.
- Pembuatan json data dummy meliputi **activity**, **article**, dan **pelatihan**.
- Membantu membuat tampilan **tentang kami** dan **aktivitas**.
- Membantu penulisan dan penyesuaian kode PHP.
- Membantu membuat plugins step form pada **pendaftaran** dan pagination pada halaman **training**.
- Membantu memperbaiki tampilan responsif.
- Membantu debugging dan penyelesaian error.
- Memberikan saran perbaikan struktur kode.

**Catatan:** AI digunakan sebagai alat bantu pengembangan. Pemilihan solusi, integrasi kode, pengujian, dan keputusan akhir dilakukan oleh developer.

## Instalasi Tema

Terdapat dua cara untuk menginstal tema WordPress ini.

### 1. Instalasi menggunakan Git Clone

Tema dapat diinstal langsung menggunakan Git tanpa perlu mengunduh file ZIP secara terpisah.

1. Buka terminal atau command prompt.
2. Masuk ke direktori instalasi WordPress.
3. Jalankan perintah berikut:

```bash
cd wp-content/themes/
```

4. Clone repository tema:

```bash
git clone https://github.com/username/repository.git company
```

Ganti URL repository dengan URL repository Git yang sebenarnya.

5. Setelah proses clone selesai, login ke Dashboard WordPress.
6. Buka menu **Appearance → Themes**.
7. Temukan tema **Company**.
8. Klik **Activate** untuk mengaktifkan tema.

#### Memperbarui Tema

Untuk mengambil perubahan terbaru dari repository, masuk ke direktori tema:

```bash
cd wp-content/themes/company
```

Kemudian jalankan:

```bash
git pull origin main
```

Perintah tersebut akan mengambil perubahan terbaru dari branch `main`.

**Catatan:**

- Pastikan Git sudah terinstal.
- Pastikan repository dapat diakses.
- Untuk repository private, pastikan autentikasi Git sudah dikonfigurasi.
- Sebaiknya lakukan commit terhadap perubahan lokal sebelum menjalankan `git pull`.

### 2. Instalasi secara Manual

Jika ingin menginstal tema secara manual, ikuti langkah berikut:

1. Unduh repository tema dari Git.
2. Ekstrak file tema jika masih dalam format ZIP.
3. Buka direktori instalasi WordPress.
4. Masuk ke folder `wp-content/themes/`.
5. Salin folder tema `company` ke dalam direktori tersebut.
6. Login ke Dashboard WordPress.
7. Buka menu **Appearance → Themes**.
8. Temukan tema **Company**.
9. Klik **Activate** untuk mengaktifkannya.

## Konfigurasi Setelah Instalasi

Setelah tema berhasil diaktifkan, lakukan konfigurasi berikut.

### 1. Mengatur Halaman Beranda

1. Buka menu **Settings → Reading**.
2. Pada bagian _Your homepage displays_, pilih **A static page**.
3. Pilih halaman yang akan digunakan sebagai Homepage.
4. Klik **Save Changes**.

### 2. Membuat Halaman Website

Buat halaman yang dibutuhkan melalui menu **Pages → Add New**, seperti:

- Beranda
- Tentang Kami
- Pelatihan
- Artikel
- Aktivitas
- Kontak

**Developed with WordPress, Bootstrap, and jQuery.**
