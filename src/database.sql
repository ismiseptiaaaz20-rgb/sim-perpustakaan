-- Website Perpustakaan | Import lewat phpMyAdmin (tab Import) atau jalankan di tab SQL
CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS returns, detail_borrow, borrowing, members, books, categories, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users(
 id_user INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE, email VARCHAR(120) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('admin','petugas','anggota') DEFAULT 'anggota'
) ENGINE=InnoDB;
CREATE TABLE categories(
 id_category INT AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(100) NOT NULL, deskripsi TEXT
) ENGINE=InnoDB;
CREATE TABLE books(
 id_book INT AUTO_INCREMENT PRIMARY KEY, id_category INT NULL, judul VARCHAR(180) NOT NULL,
 penulis VARCHAR(120), penerbit VARCHAR(120), tahun_terbit YEAR, isbn VARCHAR(30), rak VARCHAR(30),
 stok INT DEFAULT 0, deskripsi TEXT,
 FOREIGN KEY(id_category) REFERENCES categories(id_category) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE members(
 id_member INT AUTO_INCREMENT PRIMARY KEY, id_user INT NULL, nomor_anggota VARCHAR(30) NOT NULL UNIQUE,
 nama VARCHAR(100) NOT NULL, email VARCHAR(120), no_hp VARCHAR(25), alamat TEXT, tanggal_daftar DATE,
 status ENUM('aktif','nonaktif') DEFAULT 'aktif',
 FOREIGN KEY(id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE borrowing(
 id_borrow INT AUTO_INCREMENT PRIMARY KEY, id_member INT NOT NULL, id_user INT NULL,
 tanggal_pinjam DATE, tanggal_jatuh_tempo DATE, status ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
 FOREIGN KEY(id_member) REFERENCES members(id_member), FOREIGN KEY(id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;
CREATE TABLE detail_borrow(
 id_detail INT AUTO_INCREMENT PRIMARY KEY, id_borrow INT NOT NULL, id_book INT NOT NULL, jumlah INT DEFAULT 1,
 FOREIGN KEY(id_borrow) REFERENCES borrowing(id_borrow) ON DELETE CASCADE, FOREIGN KEY(id_book) REFERENCES books(id_book)
) ENGINE=InnoDB;
CREATE TABLE returns(
 id_return INT AUTO_INCREMENT PRIMARY KEY, id_borrow INT NOT NULL UNIQUE, tanggal_kembali DATE, total_denda INT DEFAULT 0,
 FOREIGN KEY(id_borrow) REFERENCES borrowing(id_borrow)
) ENGINE=InnoDB;

-- Akun demo: admin/admin123 | petugas/petugas123 | anggota/anggota123
INSERT INTO users(nama,username,email,password,role) VALUES
('Administrator','admin','admin@local.test','$2y$12$xct88degpy0DKF6/KzyF3edA6f4yC8bUD4rsdFhcUTkOotZ2HOUZq','admin'),
('Petugas Perpustakaan','petugas','petugas@local.test','$2y$12$BmxBe4FX.hWH5qUnR0NfC.HZU2dixJecy5BilUQFmBEPweIZrvN3C','petugas'),
('Siti Rahma','anggota','anggota@local.test','$2y$12$zWMoxe2fIy47FEt/qNKdMeG95Wsfn0fxaQlz0KT0D7pqaK0t5XkkO','anggota');

INSERT INTO categories(nama_kategori,deskripsi) VALUES
('Pemrograman','Buku bahasa pemrograman dan pengembangan perangkat lunak'),
('Teknologi','Teknologi informasi dan jaringan'),
('Novel','Karya sastra dan fiksi'),
('Sains','Ilmu pengetahuan alam'),
('Sejarah','Sejarah Indonesia dan dunia'),
('Bisnis','Manajemen, ekonomi, dan kewirausahaan');

INSERT INTO books(id_category,judul,penulis,penerbit,tahun_terbit,isbn,rak,stok,deskripsi) VALUES
(1,'Dasar Python','Abdul Kadir','Andi',2023,'9786020000011','A-01',4,'Pengantar pemrograman Python untuk pemula.'),
(1,'Belajar PHP & MySQL','Budi Raharjo','Informatika',2022,'9786020000012','A-02',5,'Membuat aplikasi web dinamis dengan PHP dan MySQL.'),
(1,'Algoritma dan Struktur Data','Rinaldi Munir','Informatika',2021,'9786020000013','A-03',3,'Konsep algoritma dan struktur data.'),
(2,'Pengantar Teknologi Informasi','Sutarman','Bumi Aksara',2022,'9786020000021','B-01',4,'Dasar-dasar teknologi informasi.'),
(2,'Jaringan Komputer','Andrew Tanenbaum','Pearson',2020,'9786020000022','B-02',2,'Prinsip dan praktik jaringan komputer.'),
(3,'Laskar Pelangi','Andrea Hirata','Bentang',2020,'9786020000031','C-01',3,'Kisah perjuangan anak-anak Belitung meraih pendidikan.'),
(3,'Bumi Manusia','Pramoedya Ananta Toer','Lentera Dipantara',2019,'9786020000032','C-02',2,'Novel sejarah masa kolonial Hindia Belanda.'),
(3,'Negeri 5 Menara','Ahmad Fuadi','Gramedia',2018,'9786020000033','C-03',4,'Enam santri dengan mimpi besar.'),
(4,'Cosmos','Carl Sagan','Gramedia',2021,'9786020000041','D-01',2,'Perjalanan menjelajahi alam semesta.'),
(5,'Sejarah Indonesia Modern','M.C. Ricklefs','Serambi',2017,'9786020000051','E-01',3,'Sejarah Indonesia sejak 1200.'),
(6,'Atomic Habits','James Clear','Gramedia',2019,'9786020000061','F-01',5,'Membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'),
(6,'Start With Why','Simon Sinek','Gramedia',2020,'9786020000062','F-02',3,'Memulai dari pertanyaan mengapa.');

INSERT INTO members(id_user,nomor_anggota,nama,email,no_hp,alamat,tanggal_daftar,status) VALUES
(3,'AGT0001','Siti Rahma','anggota@local.test','081234567890','Adiwerna, Tegal',CURDATE(),'aktif'),
(NULL,'AGT0002','Budi Santoso','budi@local.test','081298765432','Slawi, Tegal',CURDATE(),'aktif'),
(NULL,'AGT0003','Dewi Lestari','dewi@local.test','085711223344','Talang, Tegal',CURDATE(),'aktif');

-- Contoh transaksi (1 sedang dipinjam, 1 terlambat, 1 sudah dikembalikan)
INSERT INTO borrowing(id_member,id_user,tanggal_pinjam,tanggal_jatuh_tempo,status) VALUES
(1,2,DATE_SUB(CURDATE(),INTERVAL 2 DAY),DATE_ADD(CURDATE(),INTERVAL 5 DAY),'dipinjam'),
(2,2,DATE_SUB(CURDATE(),INTERVAL 12 DAY),DATE_SUB(CURDATE(),INTERVAL 5 DAY),'dipinjam'),
(3,2,DATE_SUB(CURDATE(),INTERVAL 20 DAY),DATE_SUB(CURDATE(),INTERVAL 13 DAY),'dikembalikan');
INSERT INTO detail_borrow(id_borrow,id_book,jumlah) VALUES (1,2,1),(2,6,1),(3,11,1);
INSERT INTO returns(id_borrow,tanggal_kembali,total_denda) VALUES (3,DATE_SUB(CURDATE(),INTERVAL 10 DAY),3000);
UPDATE books SET stok=stok-1 WHERE id_book IN (2,6);
