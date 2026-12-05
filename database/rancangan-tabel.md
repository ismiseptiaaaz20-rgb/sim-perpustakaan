# Rancangan Basis Data — SIM Perpustakaan

Sumber: Laporan Perancangan SIM Perpustakaan, bagian 3.8 dan 3.10. Rancangan ini merupakan usulan awal; tipe data dan aturan rinci disesuaikan pada tahap implementasi.

Diagram: [ERD](erd.png) dan [Class Diagram](class-diagram.png).

## Entitas dan Relasi

Entitas inti: Pengguna, Buku, Kategori, Anggota, Peminjaman, Detail Pinjam, dan Pengembalian.

- Satu kategori dapat memiliki banyak buku.
- Satu anggota dapat memiliki banyak transaksi peminjaman.
- Satu transaksi peminjaman dapat memiliki beberapa detail buku.
- Data pengembalian terhubung dengan transaksi peminjaman.

## Struktur Tabel

| Tabel | Kolom |
|---|---|
| pengguna | id_pengguna (PK), nama, username, password_hash, role, status |
| kategori | id_kategori (PK), nama_kategori, deskripsi |
| buku | id_buku (PK), id_kategori (FK), kode_buku, ISBN, judul, penulis, penerbit, tahun_terbit, lokasi_rak, stok_total, stok_tersedia |
| anggota | id_anggota (PK), nomor_anggota, nama, alamat, no_hp, email, tanggal_daftar, status |
| peminjaman | id_pinjam (PK), id_anggota (FK), id_pengguna (FK), tanggal_pinjam, tanggal_jatuh_tempo, status |
| detail_pinjam | id_detail (PK), id_pinjam (FK), id_buku (FK), jumlah |
| pengembalian | id_kembali (PK), id_pinjam (FK), id_pengguna (FK), tanggal_kembali, hari_terlambat, total_denda, status_denda |
