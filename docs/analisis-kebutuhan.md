# Analisis Kebutuhan — SIM Perpustakaan

Sumber: Laporan Perancangan Sistem Informasi Manajemen Perpustakaan (BAB I dan BAB II).

## Gambaran Umum

Perpustakaan merupakan fasilitas penyedia sumber informasi dan bahan bacaan yang mendukung kegiatan belajar, penelitian, dan pengembangan pengetahuan. Pada pengelolaan manual, pencatatan buku dan transaksi membutuhkan waktu lama, ketersediaan buku sulit diketahui, dan perhitungan keterlambatan rawan salah. Sistem Informasi Manajemen Perpustakaan (SIM Perpustakaan) dirancang untuk membantu pengelolaan data dan layanan secara terkomputerisasi dengan tiga pengguna utama: administrator, petugas perpustakaan, dan anggota.

## Identifikasi Permasalahan

- Pencatatan data buku dan anggota masih berpotensi dilakukan secara manual.
- Petugas membutuhkan waktu untuk mencari informasi ketersediaan dan lokasi buku.
- Pencatatan peminjaman dan pengembalian berisiko mengalami kesalahan.
- Perhitungan keterlambatan dan denda dapat dilakukan secara tidak konsisten.
- Penyusunan laporan jumlah buku dan transaksi membutuhkan proses rekapitulasi.
- Riwayat transaksi sulit ditelusuri apabila arsip tidak tersimpan dengan baik.

## Batasan Masalah

1. Sistem berfokus pada manajemen perpustakaan sekolah atau perguruan tinggi dalam lingkup satu perpustakaan.
2. Fitur meliputi login, pengelolaan pengguna, buku, kategori, anggota, peminjaman, pengembalian, denda, pencarian katalog, dan laporan.
3. Administrator mengelola data master dan akun pengguna.
4. Petugas melayani pendaftaran anggota serta transaksi peminjaman dan pengembalian.
5. Anggota dapat mencari katalog dan melihat riwayat peminjaman sesuai hak akses.

Pembayaran denda online, integrasi e-book, dan akses antarperpustakaan tidak dibahas secara rinci.

## Tujuan

- Merancang sistem yang membantu pengelolaan data buku dan anggota secara terstruktur.
- Mempermudah petugas dalam mencatat peminjaman dan pengembalian.
- Membantu pemantauan ketersediaan stok buku.
- Menyediakan pencatatan keterlambatan dan denda secara konsisten.
- Mempermudah pencarian katalog dan penelusuran riwayat transaksi.
- Menyediakan laporan yang mendukung evaluasi pengelolaan perpustakaan.

## Deskripsi Aktor

| Aktor | Tanggung jawab | Hak akses |
|---|---|---|
| Administrator | Mengatur sistem dan mengelola data utama | Login; kelola pengguna; kelola buku; kelola kategori dan rak; kelola anggota; melihat laporan; pencadangan data |
| Petugas Perpustakaan | Menjalankan pelayanan harian | Login; mencari buku; mendaftarkan anggota; memproses peminjaman dan pengembalian; mencatat denda; melihat data transaksi |
| Anggota | Pengguna layanan yang terdaftar | Login; mencari katalog; melihat detail buku; melihat status dan riwayat peminjaman; mengajukan perpanjangan sesuai kebijakan |

## Kebutuhan Fungsional

1. Sistem menyediakan autentikasi login dan logout.
2. Sistem menyediakan pengelolaan data buku, kategori, rak, dan pengguna.
3. Sistem menyediakan pendaftaran serta pengelolaan data anggota.
4. Sistem mencatat transaksi peminjaman dan detail buku yang dipinjam.
5. Sistem memproses pengembalian, memperbarui stok, dan menghitung keterlambatan/denda.
6. Sistem menyediakan pencarian katalog berdasarkan judul, penulis, ISBN, atau kategori.
7. Sistem menyediakan riwayat peminjaman anggota.
8. Sistem menghasilkan laporan data buku, anggota, peminjaman, pengembalian, dan denda.

## Kebutuhan Nonfungsional

- **Keamanan:** akses menu dibatasi berdasarkan peran pengguna.
- **Kemudahan penggunaan:** antarmuka dibuat konsisten dan mudah dipahami.
- **Keandalan:** transaksi harus tersimpan dengan validasi untuk mencegah data tidak konsisten.
- **Kinerja:** pencarian dan penampilan data dirancang agar responsif untuk jumlah data yang wajar.
- **Pemeliharaan:** struktur modul dan basis data terorganisasi agar mudah dikembangkan.

## Aturan Proses Bisnis

- Anggota harus terdaftar dan berstatus aktif untuk melakukan peminjaman.
- Buku hanya dapat dipinjam apabila stok tersedia dan tidak sedang diblokir.
- Jumlah maksimal buku dan lama peminjaman ditentukan oleh kebijakan perpustakaan.
- Tanggal jatuh tempo dihitung berdasarkan tanggal pinjam dan durasi pinjam yang berlaku.
- Denda dihitung apabila tanggal pengembalian melewati tanggal jatuh tempo sesuai tarif pengelola.
- Setelah pengembalian disimpan, stok tersedia diperbarui dan status transaksi menjadi selesai apabila seluruh buku telah kembali.

## User Story

| ID | Sebagai | Saya ingin | Agar | Kriteria penerimaan | Prioritas |
|---|---|---|---|---|---|
| US-01 | Administrator | Login dan mengelola data buku serta kategori | Data koleksi tersimpan teratur | Akun valid dapat masuk; administrator dapat menambah, melihat, mengubah, dan menghapus data buku; data wajib divalidasi | Tinggi |
| US-02 | Petugas | Mendaftarkan dan memperbarui data anggota | Data anggota tersimpan dan mudah ditemukan | Formulir memeriksa kelengkapan dan nomor anggota ganda; data valid tersimpan | Tinggi |
| US-03 | Petugas | Mencatat peminjaman dan pengembalian buku | Transaksi dan ketersediaan stok tercatat dengan benar | Sistem memeriksa status anggota dan stok; menyimpan tanggal jatuh tempo; saat pengembalian stok diperbarui dan denda dihitung | Tinggi |
| US-04 | Anggota | Mencari katalog dan melihat riwayat peminjaman | Dapat mengetahui informasi dan ketersediaan buku | Pencarian dengan judul, penulis, ISBN, atau kategori; hasil menampilkan ketersediaan dan lokasi rak | Sedang |
