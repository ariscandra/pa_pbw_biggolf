SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS log_moderasi;
DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS admin_pengguna;

CREATE TABLE admin_pengguna (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username        VARCHAR(64) NOT NULL UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,
  nama_tampil     VARCHAR(120) NOT NULL DEFAULT '',
  dibuat_pada     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ulasan (
  id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_pengulas           VARCHAR(120) NOT NULL,
  avatar_url              VARCHAR(512) NULL,
  rating_total            TINYINT UNSIGNED NOT NULL COMMENT '1-5, ringkasan kartu',
  rating_kebersihan       TINYINT UNSIGNED NOT NULL,
  rating_kenyamanan_bay   TINYINT UNSIGNED NOT NULL,
  rating_kualitas_caddy   TINYINT UNSIGNED NOT NULL,
  rating_harga            TINYINT UNSIGNED NOT NULL,
  tag_kunjungan           VARCHAR(64) NOT NULL COMMENT 'Pemula|Rutin|Kunjungan Pertama|Olahraga Malam',
  paket                   ENUM('Reguler','Kecil') NOT NULL,
  isi_ulasan              TEXT NOT NULL,
  terverifikasi           TINYINT(1) NOT NULL DEFAULT 0,
  status_tampil           ENUM('menunggu','disetujui','disembunyikan') NOT NULL DEFAULT 'menunggu',
  jumlah_suka             INT UNSIGNED NOT NULL DEFAULT 0,
  jumlah_tidak_suka       INT UNSIGNED NOT NULL DEFAULT 0,
  tanggal_kunjungan       DATE NOT NULL,
  dibuat_pada             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  diubah_pada             DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_rating_total CHECK (rating_total BETWEEN 1 AND 5),
  CONSTRAINT chk_aspek_kebersihan CHECK (rating_kebersihan BETWEEN 1 AND 5),
  CONSTRAINT chk_aspek_kenyamanan CHECK (rating_kenyamanan_bay BETWEEN 1 AND 5),
  CONSTRAINT chk_aspek_caddy CHECK (rating_kualitas_caddy BETWEEN 1 AND 5),
  CONSTRAINT chk_aspek_harga CHECK (rating_harga BETWEEN 1 AND 5),
  CONSTRAINT chk_vote_non_negatif CHECK (jumlah_suka >= 0 AND jumlah_tidak_suka >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_ulasan_status_dibuat ON ulasan (status_tampil, dibuat_pada DESC);
CREATE INDEX idx_ulasan_rating_total ON ulasan (rating_total);
CREATE INDEX idx_ulasan_tag ON ulasan (tag_kunjungan);

CREATE TABLE log_moderasi (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ulasan_id     INT UNSIGNED NOT NULL,
  admin_id      INT UNSIGNED NOT NULL,
  aksi          VARCHAR(32) NOT NULL,
  catatan       VARCHAR(255) NULL,
  dibuat_pada   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_ulasan FOREIGN KEY (ulasan_id) REFERENCES ulasan(id) ON DELETE CASCADE,
  CONSTRAINT fk_log_admin FOREIGN KEY (admin_id) REFERENCES admin_pengguna(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
