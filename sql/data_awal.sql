-- Big Golf - Data Awal Database Ulasan & Admin
-- Jalankan SETELAH impor skema.sql.

SET NAMES utf8mb4;

INSERT INTO admin_pengguna (username, password_hash, nama_tampil) VALUES
('admin', '$2y$10$x/dWVjku6WM9a.itjy3Jm.nYB0eigncKdzZRQwLZSUJPy/CA3g7US', 'Administrator');

INSERT INTO ulasan (
  nama_pengulas, avatar_url, rating_total,
  rating_kebersihan, rating_kenyamanan_bay, rating_kualitas_caddy, rating_harga,
  tag_kunjungan, paket, isi_ulasan, terverifikasi, status_tampil,
  jumlah_suka, jumlah_tidak_suka, tanggal_kunjungan, dibuat_pada
) VALUES
('Rian Putra', '/assets/img/avatar/default-1.png', 5, 5, 5, 5, 4, 'Pemula', 'Reguler', 'Area bersih, caddy sabar, cocok buat latihan teknik dasar.', 1, 'disetujui', 14, 1, '2026-01-11', '2026-01-12 09:20:00'),
('Dimas Aji', '/assets/img/avatar/default-2.png', 4, 4, 4, 5, 4, 'Rutin', 'Reguler', 'Bay nyaman dipakai sore hari, alur check-in cepat.', 1, 'disetujui', 9, 0, '2026-01-14', '2026-01-15 17:05:00'),
('Salsa Maharani', NULL, 4, 5, 4, 4, 4, 'Kunjungan Pertama', 'Kecil', 'Pertama kali coba, staf membantu jelaskan paket dengan jelas.', 1, 'disetujui', 7, 1, '2026-01-18', '2026-01-19 10:12:00'),
('Arga Pratama', NULL, 3, 3, 4, 3, 4, 'Olahraga Malam', 'Kecil', 'Malam cukup ramai, tetap nyaman walau menunggu sebentar.', 0, 'disetujui', 3, 2, '2026-01-22', '2026-01-23 20:45:00'),
('Nadia Anindya', '/assets/img/avatar/default-3.png', 5, 5, 5, 4, 4, 'Rutin', 'Reguler', 'Konsisten bagus dari kebersihan sampai kualitas pendamping latihan.', 1, 'disetujui', 12, 0, '2026-02-01', '2026-02-02 08:30:00'),
('Ilham Saputra', NULL, 4, 4, 4, 4, 3, 'Pemula', 'Kecil', 'Harga paket kecil masih masuk, fasilitas inti lengkap.', 0, 'menunggu', 0, 0, '2026-02-06', '2026-02-06 19:10:00'),
('Tika Ramadhani', '/assets/img/avatar/default-4.png', 5, 5, 5, 5, 5, 'Kunjungan Pertama', 'Reguler', 'Pengalaman pertama menyenangkan, instruksi caddy sangat membantu.', 1, 'menunggu', 1, 0, '2026-02-09', '2026-02-09 14:15:00'),
('Bayu Kurniawan', NULL, 3, 3, 3, 3, 3, 'Olahraga Malam', 'Reguler', 'Pernah datang saat padat, tetap layak namun perlu atur jadwal.', 0, 'disembunyikan', 2, 4, '2026-02-12', '2026-02-13 21:00:00'),
('Maya Lestari', '/assets/img/avatar/default-5.png', 4, 4, 5, 4, 4, 'Rutin', 'Kecil', 'Suka variasi latihan di bay, penerangan malam juga oke.', 1, 'disetujui', 6, 1, '2026-02-16', '2026-02-17 18:25:00'),
('Fikri Aditya', NULL, 5, 5, 4, 5, 4, 'Pemula', 'Reguler', 'Program latihan dasar terasa terstruktur, progres lebih terarah.', 1, 'disetujui', 8, 0, '2026-02-20', '2026-02-21 11:40:00');

INSERT INTO log_moderasi (ulasan_id, admin_id, aksi, catatan) VALUES
(1, 1, 'setujui', 'Ulasan informatif dan sesuai pedoman.'),
(2, 1, 'setujui', 'Layak tampil di halaman publik.'),
(8, 1, 'sembunyikan', 'Perlu tindak lanjut internal sebelum ditampilkan.');
