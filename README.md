#sistem manajemen kepanitiaan kampus (UAS)

aplikasi web berbasis PHP native dan mysql untuk mengelola data kepanitiaan kampus dengan konsep database berelasi (CRUD lengkap).

## fitur utama 

- **dashboard ringkasan:** menampilkan total divisi, kegiatan, dan anggota panitian secara real-time.
-**CRUD data divisi:** tambah, tampil, ubah, dan hapus data divisi kepanitiaan.
-**CRUD data kegiatan:** tambah, tampil, ubah, dan hapus jadwal dan lokasi kegiatan kampus.
-**CRUD data anggota panitia (berelasi):** menghubungkan data mahasiswa dengan tabel 'kegiatan' dan 'divisi' menggunakan foreign key, dropdown relasi, query 'JOIN', serta fitur pencarrian data.

## cara menjalankan

pindahkan folder proyek ke dalam direktori 'C:\xampp\htdocs\'.
jalankan **apache** dan **mysql** melalui XAMPP control panel.
buat database baru bernama 'db_panitia_uas' di 'http://localhost/phpmyadmin', lalu import file 'db_panitia_uas.sql'.
buka browser dan akses 'http://localhost/uas-kepanitiaan-kampus/'.
