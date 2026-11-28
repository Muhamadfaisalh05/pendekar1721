# Prompt Desain UI PENDEKAR1721

Dokumen ini berisi prompt siap salin untuk membuat rancangan UI setiap halaman PENDEKAR1721. Gunakan **Prompt Induk** terlebih dahulu, lalu tambahkan prompt halaman yang ingin dirancang.

## Prompt Induk

```text
Buat desain UI halaman web untuk PENDEKAR1721 dalam bahasa Indonesia. Pertahankan konten, peran, informasi, dan aksi yang disebutkan; jangan menambah fitur atau mengubah aturan kerja aplikasi. Buat layout responsif untuk desktop 1440 px, tablet, dan ponsel 390 px, dengan hierarki jelas, aksesibilitas yang baik, kontras memadai, serta state loading, kosong, dan error yang relevan.

Gunakan identitas visual sesuai area:
- Website publik: biru navy institusional, logo Dinas Sosial, tampilan profesional dan ramah.
- Panel Admin: sidebar navy, area konten terang, gaya pemerintahan modern.
- Panel Klien: aksen hijau, personal, sederhana, dan suportif.
- SEMARAK: aksen indigo/ungu, antarmuka operasional yang jelas dan mudah digunakan.

Gunakan teks berbahasa Indonesia. Jangan menampilkan data personal yang tidak disebutkan atau mengarang data yang terlihat nyata.
```

## A. Website Publik dan Login

### 1. Beranda

```text
Desain beranda publik PENDEKAR1721 sebagai landing page institusional yang bisa di-scroll. Susun header dengan logo, navigasi anchor, menu mobile, dan tombol Login; hero dengan identitas UPTD PPSGBR, deskripsi direktori tenaga kerja terampil, serta CTA “Lihat Profil” dan “Jelajahi Data”; bagian profil lembaga; tiga kartu statistik (Total Klien, Sedang Bekerja, Program & Pelatihan); kartu program/pelatihan dan keterampilan; pencarian nama klien; kartu klien dengan foto, nama, status kerja, ringkasan profil, dan tautan Lihat Profil; pagination, empty state, CTA bawah, serta footer. Gunakan konten yang tersedia dan jangan menambahkan filter yang belum ditampilkan.
```

### 2. Profil Publik Klien

```text
Desain halaman profil tenaga kerja publik. Tampilkan breadcrumb, foto atau avatar pengganti, nama, status pekerjaan, pendidikan, jenis kelamin, ringkasan, metrik umur/tinggi/berat jika tersedia, dan tombol kembali ke beranda. Lanjutkan dengan kartu Informasi Pribadi, Dokumen & Sertifikat, Wilayah Kerja, Pelatihan, Pengalaman Kerja berbentuk timeline, dan Keterampilan. Dukung kondisi data yang kosong tanpa membuat data contoh yang terlihat seperti data nyata.
```

### 3. Login

```text
Desain halaman login terpadu untuk Admin, Admin Absensi, dan Klien. Gunakan latar foto institusi dengan overlay navy, identitas singkat di sisi kiri pada desktop, dan kartu form di sisi kanan. Form berisi email, kata sandi dengan kontrol tampil/sembunyi, “Ingat saya”, tautan bantuan, tombol Masuk, pesan validasi/error, serta pesan logout sukses. Pada ponsel, utamakan form dan pertahankan akses kembali ke beranda. Jangan menampilkan pilihan peran karena autentikasi terpadu menentukan tujuan setelah login.
```

### 4. Program Menjahit

```text
Desain halaman detail Program Menjahit dengan breadcrumb, judul dan pengantar, area Tentang Program dengan foto praktik dan deskripsi, area Sejarah Menjahit berupa tiga tahap, catatan bahwa sejarah bersifat umum, serta tombol kembali ke Program & Pelatihan. Gunakan susunan dua kolom yang berubah menjadi satu kolom di ponsel.
```

### 5. Program Bimbingan Sosial

```text
Desain halaman detail Program Bimbingan Sosial. Tampilkan breadcrumb, pengantar tentang kemandirian dan interaksi sosial, foto kegiatan, deskripsi program, tiga tahap sejarah/perkembangan pendampingan sosial, catatan konteks umum, dan tombol kembali ke daftar program. Gunakan visual yang hangat dan suportif tanpa kesan klinis atau menghakimi peserta.
```

### 6. Program Montir Motor

```text
Desain detail program Montir Motor menggunakan pola halaman program institusional: breadcrumb, judul, deskripsi, foto bengkel bila tersedia, penjelasan pelatihan perawatan dan pemeriksaan dasar, tiga poin perkembangan keterampilan, catatan sejarah umum, dan tombol kembali ke program. Jangan menyatakan kegiatan spesifik lembaga yang tidak ada di konten.
```

### 7. Program Montir Mobil

```text
Desain detail program Montir Mobil dengan breadcrumb, judul, pengantar, bagian Tentang Program, isi tentang keselamatan kerja, pemeriksaan komponen dan diagnosis dasar, tiga poin sejarah/perkembangan keterampilan mekanik, catatan umum, serta tombol kembali. Pertahankan pola visual halaman detail program lain.
```

### 8. Program Tata Boga

```text
Desain detail program Tata Boga dengan breadcrumb, judul, pengantar, foto praktik, penjelasan persiapan bahan, kebersihan pangan dan penyajian, tiga poin sejarah perkembangan tata boga, catatan umum, dan tombol kembali ke Program & Pelatihan. Gunakan visual kuliner yang bersih dan institusional, bukan dekorasi restoran komersial.
```

## B. Panel Admin

### 9. Dashboard Admin

```text
Desain dashboard Admin PENDEKAR1721 dengan sidebar navy, topbar, dan area konten terang. Tampilkan kartu agregat Anak Binaan Aktif, Siap Diluluskan, Akun Draft, Alumni, Total Akun Klien, dan Admin; grafik binaan per angkatan, komposisi status akun, dan pertumbuhan akun 12 bulan; panel Perlu Tindakan untuk akun Draft, status migrasi, dan anak tanpa akun; serta Akses Cepat ke Import Data, Anak Binaan, User, dan Kegiatan. Tampilkan angka agregat saja—jangan tampilkan nama atau email pengguna.
```

### 10. Daftar User Admin

```text
Desain halaman tabel manajemen User dengan pencarian, filter jenis akun dan status, serta kolom nama, jenis user, status, dan ketersediaan kerja. Kolom ID Anak dan tanggal lulus dapat menjadi kolom tambahan yang tersembunyi secara default. Sediakan aksi lihat, edit, reset kata sandi, dan hapus dengan konfirmasi yang jelas. Tampilkan state tabel kosong dan loading; jangan mengarang aksi massal.
```

### 11. Buat User Admin

```text
Desain form pembuatan akun dengan bagian data utama: nama, email, password, konfirmasi password, jenis user, dan status. Bedakan pilihan Administrator Pendekar, Admin Absensi, dan Klien secara mudah dipahami. Fokus pada form akun; jangan memasukkan seluruh data profil Klien ke halaman pembuatan akun.
```

### 12. Lihat User Admin

```text
Desain halaman detail akun User yang memudahkan admin membaca identitas akun, status, dan informasi profil klien bila tersedia. Susun data profil, pengalaman kerja, foto, pelatihan, dan penempatan wilayah secara terstruktur. Sertakan tombol Edit di area aksi, tanpa membuat data yang tidak tersedia.
```

### 13. Edit User Admin

```text
Desain form edit User dengan bagian Data Utama, Data Profil klien, pengalaman kerja yang bisa ditambah/diurutkan, foto profil, pelatihan, serta penempatan wilayah. Tampilkan data profil hanya ketika jenis akun adalah Klien. Berikan pemisahan visual yang jelas antara pengaturan akun dan data profesional.
```

### 14. Anak Binaan di Admin Filament

```text
Desain halaman “Anak Binaan” di panel Admin Filament: tabel dengan pencarian, filter angkatan dan status, kolom identitas/status, serta informasi akun Klien dan alamat bila tersedia. Sediakan tambah/edit/hapus dengan konfirmasi. Tambahkan aksi “Luluskan & Aktifkan Akun Klien” dengan modal ringkasan identitas, email, tanggal lulus, dan peringatan bahwa password sementara hanya ditampilkan satu kali. Bedakan halaman ini dari Data Anak pada SEMARAK.
```

### 15. Kegiatan di Admin Filament

```text
Desain halaman administrasi Kegiatan untuk SEMARAK: tabel uraian kegiatan, ID, jumlah nilai terkait, pencarian, tambah/edit/hapus, dan konfirmasi sebelum menghapus karena evaluasi serta jadwal terkait ikut terdampak. Gunakan tampilan ringkas yang konsisten dengan panel Admin.
```

### 16. Data Master Sederhana

Gunakan prompt ini untuk halaman **Area**, **Jenjang Pendidikan**, **Agama**, atau **Suku**. Ganti teks dalam kurung siku sesuai halaman.

```text
Desain halaman CRUD tabel sederhana untuk data master [NAMA HALAMAN]. Tampilkan judul halaman, pencarian, tabel nama data, tombol tambah, serta aksi lihat/edit/hapus dan konfirmasi penghapusan. Form tambah/edit cukup berisi satu field nama; jangan menambahkan deskripsi atau atribut lain.
```

### 17. Master Keterampilan

```text
Desain halaman kelola Keterampilan dengan tabel foto, nama, cuplikan dua deskripsi, pencarian, dan aksi CRUD. Form memiliki nama keterampilan, Deskripsi 1, Deskripsi 2, serta upload dan preview gambar. Berikan hierarki yang membuat pengelolaan gambar dan isi teks mudah dipindai.
```

### 18. Master Pelatihan

```text
Desain halaman kelola Pelatihan dengan tabel foto, nama pelatihan, cuplikan deskripsi, dan aksi CRUD. Form berisi nama, dua deskripsi, serta upload/preview gambar. Pastikan tampilan tabel tetap terbaca saat deskripsi panjang dan layout form nyaman di ponsel.
```

### 19. Import Data Admin

```text
Desain halaman impor data dengan alur yang jelas: pilih mode impor, unggah file Excel/Word dan foto opsional, opsi penautan/duplikat yang relevan, unduh template, lalu Preview Data. Setelah preview, tampilkan ringkasan total/valid/peringatan/error/dilewati, tabel preview dengan pencarian/filter/paginasi, daftar error dan duplikat, rencana impor per baris, serta tombol impor yang terlihat tetapi dinonaktifkan bila ada error. Setelah proses, tampilkan hasil per baris dan unduhan laporan. Pisahkan aksi penting dan beri penekanan pada konfirmasi sebelum menyimpan.
```

## C. Panel Klien

### 20. Dashboard Klien

```text
Desain dashboard personal dengan aksen hijau. Tampilkan sambutan nama klien, status akun, progress kelengkapan profil, jumlah alumni sebagai angka agregat, jumlah pelatihan milik klien, daftar pelatihan sendiri, daftar field profil yang masih kosong, tombol Lengkapi Profil, dan akses cepat Ubah Profil/Data Pelatihan. Jangan tampilkan nama atau email milik klien lain. Direktori alumni hanya tampil bila fitur diaktifkan.
```

### 21. Ubah Profil Klien

```text
Desain form profil milik klien sendiri, dibagi menjadi Data Profil, Data Pengalaman Bekerja, dan Data Lainnya. Muat deskripsi, tanggal/tempat lahir, jenis kelamin, tinggi/berat, alamat KTP dan domisili, pendidikan, agama, suku, status dokumen, pengalaman kerja yang dapat ditambah/diurutkan, serta upload foto profil. Kelompokkan field agar form panjang tetap mudah diselesaikan; tampilkan aksi simpan dan validasi yang jelas.
```

### 22. Data Pelatihan Klien

```text
Desain halaman baca-saja “Data Pelatihan” dengan tabel nama pelatihan dan tanggal ditambahkan, pencarian, sorting, serta empty state yang menjelaskan data dikelola oleh admin. Jangan tampilkan kontrol tambah, edit, atau hapus.
```

### 23. Data Alumni Klien (Kondisional)

```text
Jika direktori alumni diaktifkan, desain halaman baca-saja berisi foto, nama, jenis kelamin, pendidikan, dan pelatihan. Sediakan pencarian/sorting dan empty state. Jangan tampilkan email, telepon, alamat, atau aksi edit/hapus. Jika fitur nonaktif, jangan tampilkan halaman atau tautannya.
```

## D. SEMARAK

### 24. Dashboard SEMARAK

```text
Desain dashboard monitoring perkembangan anak dengan header SEMARAK dan navigasi ke Input Evaluasi, Data Anak, Summary Individu, Rapor, Pengaturan, serta tautan kembali ke PENDEKAR1721. Tampilkan tanggal/waktu, hero “Pantau perkembangan anak”, empat kartu persentase evaluasi (Sesuai, Dengan arahan, Terlambat, Tidak dilakukan), jumlah anak/kegiatan/penilaian, tren evaluasi harian, dan panel filter angkatan/status/rentang tanggal. Sertakan empty state grafik dan indikator pembaruan data.
```

### 25. Input Evaluasi SEMARAK

```text
Desain halaman Input Evaluasi Karakter dengan pemilih tanggal, petunjuk singkat, dan pilihan anak sakit/izin untuk tanggal tersebut. Kelompokkan evaluasi menurut kegiatan dalam accordion. Di setiap kegiatan, sediakan aksi bulk “Sesuai”, “Arahan”, “Telat”, “Tidak”, pilihan nilai per anak, status penyimpanan, dan tombol Simpan Penilaian. Buat interaksi padat tetapi tetap jelas pada ponsel.
```

### 26. Data Anak SEMARAK

```text
Desain halaman Data Anak untuk pengelolaan daftar anak asuh: tombol Input Anak membuka modal, form berisi ID, nama, jenis kelamin, asal daerah, agama, umur, angkatan, dan status; daftar anak dalam tabel desktop dan kartu pada ponsel. Sertakan aksi simpan/batal serta state kosong. Ini halaman SEMARAK, bukan halaman Anak Binaan di Admin Filament.
```

### 27. Summary & Analisis Individu

```text
Desain halaman ringkasan individu dengan pemilih anak, rentang tanggal, tombol muat ulang, area identitas anak, kartu ringkasan nilai, pesan status, dan tabel rekap per kegiatan: Sesuai, Arahan, Telat, Tidak, Libur, dan Skor. Prioritaskan keterbacaan data dan tampilan tabel responsif.
```

### 28. Rapor

```text
Desain halaman Rapor yang berpusat pada dokumen resmi siap cetak. Sediakan pemilih anak, periode harian/mingguan/bulanan/custom, tanggal custom, Simpan Catatan, dan Cetak. Pratinjau dokumen memuat kop surat instansi, identitas anak/periode, ringkasan skor, rekap per kegiatan, catatan perilaku, dan rekomendasi. Buat versi cetak rapi dengan kontrol aplikasi disembunyikan saat print.
```

### 29. Pengaturan SEMARAK

```text
Desain halaman pengaturan dalam dua bagian. Pertama, jadwal aktif per kegiatan dengan pilihan Setiap Hari, Hari Kerja, Beberapa Rentang, atau Hari Tertentu; tampilkan pemilih hari/rentang sesuai pilihan serta tombol Simpan Jadwal. Kedua, masa pembinaan per angkatan dengan total anak, tanggal selesai, dan tombol Simpan & Terapkan Aturan. Gunakan tabel responsif dan status simpan yang jelas.
```

## Referensi Source

- Rute publik: [routes/web.php](../routes/web.php)
- Rute dan halaman SEMARAK: [routes/absensi.php](../routes/absensi.php), [resources/views/absensi](../resources/views/absensi)
- Halaman publik: [resources/views/front](../resources/views/front), [resources/views/welcome.blade.php](../resources/views/welcome.blade.php), [resources/views/auth/login.blade.php](../resources/views/auth/login.blade.php)
- Panel Admin: [app/Filament/Resources](../app/Filament/Resources), [app/Filament/Pages/ImportData.php](../app/Filament/Pages/ImportData.php)
- Panel Klien: [app/Filament/Client](../app/Filament/Client)
