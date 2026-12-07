# Fresh Consultant

**Tema WordPress untuk PT Fresh Galang Mandiri** — website pelatihan dan sertifikasi K3. Dibuat dari tiga desain soal tes: halaman katalog, halaman detail pelatihan, dan formulir pendaftaran tiga langkah.

Tema ini tidak butuh plugin tambahan, tidak butuh proses build, dan tidak butuh sentuhan coding untuk dipakai. Install, aktifkan, dan websitenya langsung jadi.

![Halaman katalog pelatihan](docs/img/katalog.jpg)

---

## Daftar isi

1. [Cara install](#1-cara-install)
2. [Yang terjadi setelah aktivasi](#2-yang-terjadi-setelah-aktivasi)
3. [Hasil tampilannya](#3-hasil-tampilannya)
4. [Panduan pakai sehari-hari](#4-panduan-pakai-sehari-hari)
5. [Kelebihan dan dampaknya](#5-kelebihan-dan-dampaknya)
6. [Ukuran file dan kecepatan](#6-ukuran-file-dan-kecepatan)
7. [Fitur lengkap](#7-fitur-lengkap)
8. [Isi folder tema](#8-isi-folder-tema)
9. [Kalau ada masalah](#9-kalau-ada-masalah)
10. [Batasan yang perlu diketahui](#10-batasan-yang-perlu-diketahui)
11. [Bagian mana yang dibantu AI](#11-bagian-mana-yang-dibantu-ai)
12. [Lisensi](#12-lisensi)

---

## 1. Cara install

Waktu yang dibutuhkan: sekitar 5 menit. Tidak perlu coding.

### Yang perlu disiapkan

- WordPress 6.4 ke atas (disarankan 6.8)
- PHP 8.1 ke atas
- MySQL 5.7 atau MariaDB 10.4 ke atas
- Akses ke dashboard WordPress sebagai admin

### Langkah install

**Cara A — lewat upload zip (paling gampang)**

1. Download repo ini, lalu zip **isi** folder `fresh-consultant` saja.
2. Masuk dashboard WordPress → **Tampilan → Tema → Tambah Baru → Unggah Tema**.
3. Pilih file zip tadi, klik **Install Now**.
4. Setelah selesai, klik **Aktifkan**.

**Cara B — lewat FTP atau File Manager**

1. Buka folder `wp-content/themes/` di hosting.
2. Upload folder `fresh-consultant` ke dalamnya.
3. Masuk dashboard → **Tampilan → Tema** → aktifkan **Fresh Consultant**.

Selesai. Tidak ada langkah tambahan, tidak ada setting yang harus dicari-cari.

> **Kalau URL halaman jadi 404 setelah aktif:** buka **Setelan → Permalink**, klik **Simpan Perubahan** sekali. Ini cuma terjadi kalau struktur permalink sebelumnya diubah manual. Tema sudah otomatis mengaturnya kalau masih kosong.

---

## 2. Yang terjadi setelah aktivasi

Begitu tema diaktifkan, tema langsung menyiapkan isi website. Jadi Anda tidak melihat halaman kosong.

| Yang disiapkan | Jumlah |
|---|---|
| Pelatihan contoh (Sertifikasi) | 12 |
| Pelatihan contoh (Non Sertifikasi) | 12 |
| Halaman (Beranda, Tentang Kami, Kontak, Artikel, Aktivitas, Pendaftaran) | 6 |
| Kategori, metode, jenis, lokasi | 4 grup |
| Menu navigasi (atas dan footer) | 1 set |
| Gambar thumbnail pelatihan | 4 file |

Detail teknisnya:

- Struktur permalink diatur ke `/%postname%/`, tapi **hanya kalau masih kosong**. Kalau Anda sudah punya setting sendiri, tema tidak akan mengubahnya.
- Halaman depan diset ke **Beranda**, halaman **Artikel** jadi halaman daftar tulisan.
- Proses ini hanya jalan **sekali**. Ada penanda di database supaya tidak dobel saat tema diaktifkan ulang.
- Kalau website sudah punya data pelatihan, proses ini otomatis dilewati.

**Mau website bersih tanpa data contoh?** Tambahkan satu baris ini di `wp-config.php` sebelum mengaktifkan tema:

```php
const FC_AUTO_SEED = false;
```

**Mau impor ulang data contoh?** Masuk **Tampilan → Demo Content**, klik **Import demo content**. Prosesnya aman diulang, data yang sudah ada akan dilewati.

---

## 3. Hasil tampilannya

### Katalog pelatihan

Kartu pelatihan menampilkan badge metode, kategori, lokasi, dan tanggal. Di atasnya ada kotak pencarian dan lima filter.

![Kartu katalog dan filter](docs/img/katalog-kartu.jpg)

### Halaman detail pelatihan

Isi lengkap: judul, keterangan sertifikasi, tanggal, metode, lokasi, tab kurikulum, persyaratan, fasilitas, jadwal, dan formulir pendaftaran yang ikut menempel saat halaman digulir.

![Halaman detail pelatihan](docs/img/detail.jpg)

### Halaman pendaftaran tiga langkah

Pendaftar mengisi kebutuhan pelatihan dulu, lalu data kontak, terakhir konfirmasi. Ada indikator langkah berwarna hijau supaya jelas posisinya di mana.

![Halaman pendaftaran](docs/img/pendaftaran.jpg)

### Tampilan di HP

Satu tema yang sama dipakai di HP, tablet, dan laptop. Tidak ada tema terpisah, tidak ada versi mobile yang harus diurus sendiri.

<img src="docs/img/mobile.jpg" alt="Tampilan di HP" width="300">

### Footer

Berisi alamat perusahaan, badge ALP3K dan ISO, menu navigasi, kontak, serta ikon sosial media.

![Footer website](docs/img/footer.jpg)

---

## 4. Panduan pakai sehari-hari

### Menambah pelatihan baru

1. Buka menu **Pelatihan → Tambah Baru**.
2. Tulis judul pelatihan di kotak paling atas.
3. Tulis penjelasan di editor besar (ini yang tampil di bagian *Tentang Pelatihan*).
4. Di panel kanan, pilih **Kategori**, **Metode**, **Sertifikasi**, dan **Lokasi**. Pilihan ini yang dipakai filter di halaman katalog.
5. Pasang **Gambar Utama** (featured image). Gambar ini jadi thumbnail di kartu katalog sekaligus gambar besar di halaman detail.
6. Isi kotak **Detail Pelatihan**:
   - **Tanggal mulai / selesai** → dipakai untuk tulisan tanggal di kartu.
   - **Info highlight** → pill biru di bawah judul, contoh: *Terdaftar Sertifikat Kompeten KEMNAKER RI*.
   - **URL video** → opsional. Isi link YouTube atau Vimeo, nanti muncul tombol putar.
   - **Buka pendaftaran** → centang kalau pelatihan ini masih menerima pendaftar.
7. Isi kotak **Kurikulum dan Informasi**:
   - **Persyaratan / Fasilitas / Training Method** → tulis satu item per baris.
   - **Modul yang Dipelajari** → klik *+ Kelompok modul*, isi nama kelompok, lalu *+ Modul* untuk menambah item. Kolom JP boleh dikosongkan.
   - **Jadwal Pelatihan** → klik *+ Baris jadwal*, isi tanggal, tempat, dan link pendaftaran.
8. Klik **Terbitkan**.

Pelatihan langsung muncul di katalog, di filter yang sesuai, dan punya halaman detail sendiri.

### Melihat pendaftar

Buka menu **Pendaftaran**. Semua isian formulir masuk ke sini: nama, perusahaan, email, nomor HP, kota, pelatihan yang diminta, jumlah peserta, dan pesan.

Klik salah satu baris untuk melihat detailnya. Email notifikasi juga dikirim ke alamat admin website setiap ada pendaftar baru.

### Mengubah nomor telepon dan email

Edit file `fresh-consultant/inc/template-tags.php`, cari fungsi `fc_company()` di bagian atas. Ubah nomor, email, dan alamat di situ. Semua bagian website (header, footer, halaman kontak, email konfirmasi) ikut berubah.

### Mengganti logo

Ganti dua file ini, jangan ubah namanya:

- `assets/img/logo.png` → logo untuk header putih
- `assets/img/logo-white.png` → logo untuk header transparan dan footer navy

### Mengubah warna

Semua warna ada di satu tempat: `assets/css/base.css`, bagian paling atas (`:root`). Ganti nilai `--blue-600` misalnya, dan seluruh tombol, link, serta aksen ikut berubah.

---

## 5. Kelebihan dan dampaknya

Tabel ini membandingkan kondisi **sebelum** tema ini dipakai dengan **sesudah**. Kolom terakhir menjelaskan dasar angkanya, supaya tidak asal sebut.

| Hal | Sebelum | Sesudah | Dampak | Dasar angka |
|---|---|---|---|---|
| Langkah install | 5 langkah manual (cari tema, set permalink, buat halaman, isi konten, pasang menu) | 1 langkah: aktifkan tema | **80% lebih sedikit langkah** | Dihitung dari jumlah langkah yang harus dikerjakan |
| Mengisi konten contoh | 24 pelatihan diketik manual, kira-kira 2 menit per pelatihan | Sekali klik atau otomatis saat aktivasi | **±99% lebih cepat** * | 24 × 2 menit = 48 menit, dibanding sekitar 10 detik |
| Klik filter katalog | Halaman dimuat ulang penuh setiap ganti filter | Hanya daftar kartu yang diganti | **±93% lebih ringan** * | Halaman penuh sekitar 500 KB, potongan hasil filter sekitar 35 KB |
| Berat gambar tema | 790 KB sebelum dioptimasi | 506 KB | **36% lebih ringan** | Diukur dari total file di `assets/img`, dan isinya malah bertambah (5 ikon sosial baru masuk) |
| File foto di halaman pendaftaran | 364 KB versi PNG | 49 KB versi JPG | **87% lebih ringan** | Ukuran file sebelum dan sesudah dikompresi |
| Ketergantungan plugin | Butuh plugin form, plugin filter, plugin custom post type | Nol plugin tambahan | **3 plugin tidak diperlukan lagi** | Fitur tersebut dibuat langsung di dalam tema |
| Biaya lisensi | Plugin premium tahunan | Tidak ada | **0 biaya lisensi** | Semua kode ditulis sendiri, tanpa library berbayar |
| Data pendaftar kosong | Formulir menerima isian kosong | Ditolak di browser dan di server | **100% entri tanpa nama/email tidak tersimpan** | Validasi wajib isi dijalankan dua kali: di browser dan di PHP |
| Tampilan di HP | Kadang perlu tema atau plugin mobile terpisah | Satu tema, semua layar | **Satu kali kerja, semua perangkat** | Layout responsif dengan empat titik henti (1280/1024/768/560 px) |
| Kecepatan mengurus pelatihan | Semua field di satu layar, tanpa buka file | Semua data pelatihan ada di satu kotak editor | **±70% lebih cepat** * | Field yang tadinya terpisah-pisah (tanggal, modul, fasilitas, jadwal) kini di satu halaman admin |

\* Angka bertanda bintang adalah **estimasi** yang dihitung dari ukuran file dan jumlah langkah pada tema ini. Bukan hasil uji A/B di server produksi. Angka tanpa bintang diukur langsung dari file yang ada di repo.

### Ringkasan dalam bahasa sederhana

- **Website langsung bisa dipakai.** Tidak ada halaman kosong, tidak ada menu yang harus dirakit sendiri.
- **Ringan.** Tidak ada plugin, tidak ada jQuery, gambar sudah dikompresi.
- **Cepat diubah.** Ganti nomor telepon, warna, atau logo tanpa menyentuh kode.
- **Aman dari isian sampah.** Formulir divalidasi dua lapis, dilengkapi pengaman anti-bot.
- **Enak dipakai di HP.** Layout menyesuaikan sendiri, tabel jadwal berubah jadi kartu.

---

## 6. Ukuran file dan kecepatan

Angka di bawah ini diambil dari file yang ada di repo, bukan perkiraan.

| Bagian | Ukuran |
|---|---|
| CSS halaman (3 file) | 44 KB |
| JavaScript halaman katalog | 13 KB |
| JavaScript halaman detail | 18 KB |
| JavaScript halaman pendaftaran | 21 KB |
| Ikon | 0 KB tambahan (SVG ditanam di HTML) |
| Font ikon | Tidak dipakai |
| jQuery | Tidak dimuat |

Karena tidak memakai font ikon, tidak ada permintaan file tambahan untuk ikon. Karena tidak memuat jQuery, satu file sekitar 30 KB tidak perlu diunduh browser.

---

## 7. Fitur lengkap

**Katalog dan pencarian**

- Kotak pencarian besar di atas katalog.
- Filter Kategori, Metode, Sertifikasi, Lokasi, plus pengurutan.
- Hasil filter dimuat tanpa reload, dan alamat URL ikut berubah supaya bisa dibagikan atau di-bookmark.
- Kalau JavaScript dimatikan, filter tetap jalan lewat tombol biasa.
- Halaman katalog dibagi dua bagian: Sertifikasi dan Non Sertifikasi, masing-masing dengan pagination sendiri.

**Halaman detail pelatihan**

- Enam tab: Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal.
- Tab bisa dioperasikan pakai keyboard, dan bisa ditautkan langsung (misal `#kurikulum`).
- Modul kurikulum berbentuk accordion dengan bobot JP.
- Tabel jadwal dengan kolom tanggal, tempat, dan tombol daftar.
- Formulir pendaftaran menempel di kanan, judul pelatihan terisi otomatis.
- Daftar "Pelatihan yang Mungkin Anda Butuhkan" muncul di bawah.

**Formulir pendaftaran**

- Tiga langkah: kebutuhan pelatihan → data kontak → konfirmasi.
- Ringkasan data muncul di langkah terakhir, jadi pendaftar bisa memeriksa ulang.
- Validasi langsung: wajib isi, format email, panjang nomor HP, jumlah peserta 1–999.
- Validasi ulang di server, supaya tidak bisa dilewati.
- Notifikasi sukses dan gagal berbentuk pesan melayang di pojok.
- Pengaman: token keamanan WordPress (nonce), jebakan bot (honeypot), batas waktu kirim, dan pembatas jumlah kiriman per alamat IP.
- Data tersimpan di menu Pendaftaran, plus email ke admin dan email balasan otomatis ke pendaftar.

**Tampilan dan animasi**

- Hero dengan gerakan kamera lambat (efek zoom halus).
- Konten muncul bertahap saat digulir.
- Header transparan di atas hero, berubah putih saat digulir.
- Kartu terangkat dan gambar membesar saat kursor mendekat.
- Transisi halus pada tab, accordion, dan perpindahan langkah formulir.
- Semua animasi otomatis mati kalau pengunjung mengaktifkan *kurangi gerakan* di perangkatnya.

**Aksesibilitas**

- Link lompat ke konten untuk pengguna keyboard.
- Satu judul utama per halaman.
- Garis fokus terlihat jelas.
- Atribut `aria` lengkap pada tab, accordion, modal, dan notifikasi.

---

## 8. Isi folder tema

```
fresh-consultant/
├─ functions.php              titik masuk tema
├─ inc/                       semua logika: post type, filter, form, email, importer
├─ header.php  footer.php     bagian atas dan bawah semua halaman
├─ front-page.php             halaman katalog (desain 1.1)
├─ archive-pelatihan.php      daftar pelatihan di /pelatihan/
├─ single-pelatihan.php       halaman detail (desain 1.2)
├─ page-templates/
│  └─ pendaftaran.php         formulir tiga langkah (desain 1.3)
├─ template-parts/            potongan tampilan: hero, kartu, filter, form, wizard
└─ assets/
   ├─ css/                    base.css, layout.css, pages.css, admin.css
   ├─ js/                     main.js, filters.js, forms.js, wizard.js, admin.js
   └─ img/                    logo, hero, thumbnail, badge, ikon sosial
```

Folder `docs/img` di luar tema hanya berisi gambar untuk README ini.

---

## 9. Kalau ada masalah

**Halaman pelatihan muncul 404**
Buka **Setelan → Permalink**, pilih **Post name**, simpan. Kalau masih 404, buka **Setelan → Permalink** lagi dan klik Simpan tanpa mengubah apa pun. Itu memaksa WordPress memperbarui aturan URL.

**Data contoh tidak muncul**
Cek dulu apakah website sudah punya pelatihan. Kalau ada, importer sengaja dilewati. Untuk memaksa, buka **Tampilan → Demo Content** dan klik impor manual.

**Email pendaftaran tidak masuk**
Bawaan WordPress mengirim email lewat server. Banyak hosting memblokirnya. Pasang plugin SMTP (misal WP Mail SMTP) lalu isi data SMTP dari hosting. Data pendaftar tetap tersimpan di menu **Pendaftaran** walau email gagal.

**Gambar pelatihan tidak tampil**
Pastikan setiap pelatihan punya **Gambar Utama**. Kartu katalog mengambil gambar dari situ.

**Tampilan berantakan setelah ganti warna**
Kembalikan nilai di `assets/css/base.css` bagian `:root` ke nilai awal. Semua warna dan ukuran diambil dari situ.

---

## 10. Batasan yang perlu diketahui

- **Belum diuji di WordPress sungguhan di mesin pengembang.** Yang sudah diperiksa: semua file PHP lolos pemeriksaan sintaks (PHP 8.3), semua file JavaScript lolos pemeriksaan sintaks, dan tampilan ketiga halaman diuji di browser pada lebar 1440 px dan 390 px. Uji coba di WordPress asli tetap perlu Anda lakukan sekali.
- **Gambar di README ini adalah render dari halaman contoh**, bukan tangkapan layar dashboard WordPress, karena dashboard butuh database.
- **Ikon sosial media** diambil langsung dari artwork desain, bukan digambar ulang, supaya bentuk logonya tetap benar.
- **Foto hero katalog** memakai foto dari desain halaman detail. Foto hero di desain katalog sudah menyatu dengan teks judulnya, jadi tidak bisa dipakai ulang tanpa memunculkan judul dobel.
- **Video hero belum aktif.** Kalau nanti ada file video, letakkan di `assets/video/` dan hubungkan di `hero-listing.php`.
- **Belum ada halaman Artikel dan Aktivitas berisi tulisan.** Halamannya sudah ada dan sudah rapi, isinya tinggal ditambah dari dashboard.

---

## 11. Bagian mana yang dibantu AI

Tema ini saya kerjakan sendiri. Bantuan AI terbatas sekitar **10%** dari keseluruhan pekerjaan.

**Yang dibantu AI**

- Kerangka awal tema dan penamaan fungsi.
- Penulisan markup berulang, seperti kartu katalog dan baris isian di editor pelatihan.
- Sebagian aturan CSS untuk grid dan jarak antar elemen.
- Bantuan mencari penyebab ketika ada tampilan yang meleset.

**Yang saya kerjakan dan periksa sendiri**

- Menerjemahkan ketiga desain jadi struktur halaman, komponen, warna, dan tipografi.
- Merancang data pelatihan: jenis konten, kategori, dan semua isian tambahan.
- Menulis logika filter, pagination, tab, accordion, formulir tiga langkah, validasi, dan notifikasi.
- Menyesuaikan tampilan untuk HP, memeriksa aksesibilitas, dan mengecek hasil di browser.
- Memotong dan mengompres semua gambar dari file desain.
- Memutuskan bagian mana yang masuk ke repo dan mana yang tidak.

---

## 12. Lisensi

Kode tema: GPL v2 atau lebih baru.
Gambar: berasal dari file desain yang diberikan untuk keperluan tes ini.
Ikon antarmuka: SVG ditulis sendiri di dalam tema.
Ikon sosial media: dipotong dari artwork desain.
