WEBSITE PERPUSTAKAAN (PHP + MySQL, XAMPP)
=========================================
CARA PASANG
1. Salin folder "perpustakaan" ke  C:\xampp\htdocs\
2. Buka XAMPP Control Panel, Start "Apache" dan "MySQL".
3. Buka http://localhost/phpmyadmin  ->  tab "Import"  ->  pilih file database.sql  ->  Go/Kirim.
   (Database db_perpustakaan beserta akun & data contoh langsung dibuat. TIDAK perlu setup_admin.php.)
4. Buka http://localhost/perpustakaan/

PENTING: database.sql menghapus lalu membuat ulang tabel. Jangan import ulang jika database
db_perpustakaan sudah berisi data, karena data lama akan terhapus. Aplikasi menggunakan
database db_perpustakaan di MySQL XAMPP melalui config/database.php.

JALAN LANGSUNG DARI FOLDER PROYEK (tanpa menyalin ke htdocs)
1. Pastikan MySQL XAMPP berjalan dan database di atas sudah di-import.
2. Buka Command Prompt, masuk ke folder proyek yang berisi index.php, lalu jalankan:
   C:\xampp\php\php.exe -S localhost:8000
3. Buka http://localhost:8000/
4. Hentikan server dengan Ctrl+C di Command Prompt.

AKUN DEMO
  Admin   : admin    / admin123
  Petugas : petugas  / petugas123
  Anggota : anggota  / anggota123

HAK AKSES
  Admin   : semua menu (termasuk Kategori)
  Petugas : buku, anggota, peminjaman, pengembalian, laporan
  Anggota : dashboard pinjaman sendiri + katalog

FITUR
  Login & registrasi anggota, dashboard statistik, katalog dengan pencarian & filter kategori,
  CRUD buku, kategori, anggota (aktif/nonaktif), peminjaman (stok otomatis),
  pengembalian dengan denda Rp1.000/hari, laporan + export CSV + cetak.

CATATAN
  - Jika MySQL memakai password, ubah di config/database.php.
  - Proteksi CSRF dan prepared statement sudah dipakai. Ganti password demo sebelum dipakai publik.
  - Tampilan tidak butuh internet (CSS lokal).
