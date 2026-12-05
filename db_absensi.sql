-- =====================================================================
-- DATABASE : db_absensi  (VERSI 2 - alur satu POV: dosen)
-- PROJECT  : Sistem Absensi Mahasiswa (CodeIgniter 4, MVC)
-- AKTOR    : dosen saja (pengguna utama + admin). Mahasiswa = DATA, bukan akun.
-- Cara pakai: HeidiSQL > File > Load SQL file > Run (F9)
--
-- Alur -> tabel:
--   1. Login dosen                 -> dosen
--   2. Kelola data mahasiswa       -> mahasiswa
--   3. Kelola mata kuliah          -> mata_kuliah, peserta_kuliah
--   4. Buat sesi pertemuan         -> pertemuan
--   5. Catat kehadiran             -> absensi (hadir/izin/sakit/alpa)
--   6. Laporan / rekap             -> v_rekap_matkul, v_rekap_pertemuan
-- =====================================================================

DROP DATABASE IF EXISTS db_absensi;
CREATE DATABASE db_absensi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_absensi;

-- ---------------------------------------------------------------------
-- 1. DOSEN : satu-satunya akun yang bisa login (NIP + password)
-- ---------------------------------------------------------------------
CREATE TABLE dosen (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nip         VARCHAR(20)  NOT NULL,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) DEFAULT NULL,
  password    VARCHAR(255) NOT NULL,
  created_at  DATETIME DEFAULT NULL,
  updated_at  DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_dosen_nip (nip),
  UNIQUE KEY uq_dosen_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. MAHASISWA : data master mahasiswa (dikelola dosen, TIDAK punya login)
-- ---------------------------------------------------------------------
CREATE TABLE mahasiswa (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nim         VARCHAR(20)  NOT NULL,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) DEFAULT NULL,
  prodi       VARCHAR(100) DEFAULT NULL,
  angkatan    YEAR DEFAULT NULL,
  created_at  DATETIME DEFAULT NULL,
  updated_at  DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_mahasiswa_nim (nim),
  UNIQUE KEY uq_mahasiswa_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. MATA_KULIAH : setiap mata kuliah diampu satu dosen
--    (dosen hanya melihat/mengelola mata kuliah miliknya)
-- ---------------------------------------------------------------------
CREATE TABLE mata_kuliah (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode        VARCHAR(10)  NOT NULL,
  nama        VARCHAR(100) NOT NULL,
  sks         TINYINT UNSIGNED NOT NULL DEFAULT 2,
  dosen_id    INT UNSIGNED NOT NULL,
  created_at  DATETIME DEFAULT NULL,
  updated_at  DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_mk_kode (kode),
  KEY idx_mk_dosen (dosen_id),
  CONSTRAINT fk_mk_dosen FOREIGN KEY (dosen_id)
    REFERENCES dosen (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. PESERTA_KULIAH : daftar mahasiswa yang mengikuti suatu mata kuliah
--    (dasar daftar nama yang muncul saat dosen mencatat kehadiran)
-- ---------------------------------------------------------------------
CREATE TABLE peserta_kuliah (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  mata_kuliah_id  INT UNSIGNED NOT NULL,
  mahasiswa_id    INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_peserta (mata_kuliah_id, mahasiswa_id),
  CONSTRAINT fk_peserta_mk FOREIGN KEY (mata_kuliah_id)
    REFERENCES mata_kuliah (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_peserta_mhs FOREIGN KEY (mahasiswa_id)
    REFERENCES mahasiswa (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. PERTEMUAN : sesi pertemuan yang dibuat dosen per mata kuliah
--    (tidak ada status dibuka/ditutup: dosen yang mengendalikan penuh)
-- ---------------------------------------------------------------------
CREATE TABLE pertemuan (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  mata_kuliah_id  INT UNSIGNED NOT NULL,
  pertemuan_ke    TINYINT UNSIGNED NOT NULL,
  tanggal         DATE NOT NULL,
  materi          VARCHAR(150) DEFAULT NULL,
  created_at      DATETIME DEFAULT NULL,
  updated_at      DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pertemuan (mata_kuliah_id, pertemuan_ke),
  CONSTRAINT chk_pertemuan_ke CHECK (pertemuan_ke BETWEEN 1 AND 16),
  CONSTRAINT fk_pertemuan_mk FOREIGN KEY (mata_kuliah_id)
    REFERENCES mata_kuliah (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. ABSENSI : status kehadiran mahasiswa per pertemuan, diisi dosen
--    UNIQUE (pertemuan_id, mahasiswa_id) = satu mahasiswa satu catatan
--    per pertemuan (mencegah ganda; mengubah status = UPDATE)
-- ---------------------------------------------------------------------
CREATE TABLE absensi (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pertemuan_id  INT UNSIGNED NOT NULL,
  mahasiswa_id  INT UNSIGNED NOT NULL,
  status        ENUM('hadir','izin','sakit','alpa') NOT NULL,
  keterangan    VARCHAR(255) DEFAULT NULL,
  created_at    DATETIME DEFAULT NULL,
  updated_at    DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_absensi (pertemuan_id, mahasiswa_id),
  KEY idx_absensi_mhs (mahasiswa_id),
  CONSTRAINT fk_absensi_pertemuan FOREIGN KEY (pertemuan_id)
    REFERENCES pertemuan (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_absensi_mhs FOREIGN KEY (mahasiswa_id)
    REFERENCES mahasiswa (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- VIEW LAPORAN (alur 6)
-- =====================================================================

-- Rekap per mata kuliah: total tiap status per mahasiswa + persentase hadir
CREATE VIEW v_rekap_matkul AS
SELECT
  mk.id   AS mata_kuliah_id,
  mk.kode AS kode_mk,
  mk.nama AS mata_kuliah,
  m.id    AS mahasiswa_id,
  m.nim,
  m.nama  AS mahasiswa,
  COUNT(DISTINCT pt.id)                         AS total_pertemuan,
  COUNT(CASE WHEN a.status = 'hadir' THEN 1 END) AS hadir,
  COUNT(CASE WHEN a.status = 'izin'  THEN 1 END) AS izin,
  COUNT(CASE WHEN a.status = 'sakit' THEN 1 END) AS sakit,
  COUNT(CASE WHEN a.status = 'alpa'  THEN 1 END) AS alpa,
  ROUND(COUNT(CASE WHEN a.status = 'hadir' THEN 1 END)
        / NULLIF(COUNT(DISTINCT pt.id), 0) * 100, 1) AS persen_hadir
FROM peserta_kuliah p
JOIN mata_kuliah mk ON mk.id = p.mata_kuliah_id
JOIN mahasiswa m    ON m.id  = p.mahasiswa_id
LEFT JOIN pertemuan pt ON pt.mata_kuliah_id = mk.id
LEFT JOIN absensi a    ON a.pertemuan_id = pt.id AND a.mahasiswa_id = m.id
GROUP BY mk.id, mk.kode, mk.nama, m.id, m.nim, m.nama;

-- Rekap per pertemuan: jumlah tiap status + yang belum dicatat
CREATE VIEW v_rekap_pertemuan AS
SELECT
  pt.id   AS pertemuan_id,
  mk.id   AS mata_kuliah_id,
  mk.kode AS kode_mk,
  mk.nama AS mata_kuliah,
  pt.pertemuan_ke,
  pt.tanggal,
  pt.materi,
  (SELECT COUNT(*) FROM peserta_kuliah pk
    WHERE pk.mata_kuliah_id = pt.mata_kuliah_id)  AS total_peserta,
  COUNT(CASE WHEN a.status = 'hadir' THEN 1 END)  AS hadir,
  COUNT(CASE WHEN a.status = 'izin'  THEN 1 END)  AS izin,
  COUNT(CASE WHEN a.status = 'sakit' THEN 1 END)  AS sakit,
  COUNT(CASE WHEN a.status = 'alpa'  THEN 1 END)  AS alpa,
  (SELECT COUNT(*) FROM peserta_kuliah pk
    WHERE pk.mata_kuliah_id = pt.mata_kuliah_id) - COUNT(a.id) AS belum_dicatat
FROM pertemuan pt
JOIN mata_kuliah mk ON mk.id = pt.mata_kuliah_id
LEFT JOIN absensi a ON a.pertemuan_id = pt.id
GROUP BY pt.id, mk.id, mk.kode, mk.nama, pt.pertemuan_ke, pt.tanggal, pt.materi;

-- =====================================================================
-- DATA CONTOH
-- Password dosen : dosen123  (login: NIP). Hash bcrypt, cocok dgn password_verify() PHP.
-- =====================================================================

INSERT INTO dosen (nip, nama, email, password, created_at, updated_at) VALUES
('198501012010011001', 'Dr. Budi Santoso, M.Kom', 'budi.santoso@kampus.ac.id',
 '$2y$10$PJ1gY6SpHZy/kJVSZjRaXumQkEnaywFujI5ahvP1HgTg0z.yLBHvu', NOW(), NOW()),
('198703152012012002', 'Siti Rahmawati, M.T', 'siti.rahmawati@kampus.ac.id',
 '$2y$10$PJ1gY6SpHZy/kJVSZjRaXumQkEnaywFujI5ahvP1HgTg0z.yLBHvu', NOW(), NOW());

INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, created_at, updated_at) VALUES
('2301001', 'Andi Pratama',  'andi@mhs.kampus.ac.id',  'Teknik Informatika', 2023, NOW(), NOW()),
('2301002', 'Bunga Lestari', 'bunga@mhs.kampus.ac.id', 'Teknik Informatika', 2023, NOW(), NOW()),
('2301003', 'Citra Dewi',    'citra@mhs.kampus.ac.id', 'Teknik Informatika', 2023, NOW(), NOW()),
('2301004', 'Dimas Saputra', 'dimas@mhs.kampus.ac.id', 'Teknik Informatika', 2023, NOW(), NOW()),
('2301005', 'Eka Wulandari', 'eka@mhs.kampus.ac.id',   'Teknik Informatika', 2023, NOW(), NOW()),
('2301006', 'Fajar Nugroho', 'fajar@mhs.kampus.ac.id', 'Teknik Informatika', 2023, NOW(), NOW());

INSERT INTO mata_kuliah (kode, nama, sks, dosen_id, created_at, updated_at) VALUES
('RPL301', 'Rekayasa Perangkat Lunak', 3, 1, NOW(), NOW()),
('PWB302', 'Pemrograman Web',          3, 1, NOW(), NOW()),
('BDS303', 'Basis Data',               3, 2, NOW(), NOW());

INSERT INTO peserta_kuliah (mata_kuliah_id, mahasiswa_id) VALUES
(1,1),(1,2),(1,3),(1,4),(1,5),(1,6),   -- RPL : semua mahasiswa
(2,1),(2,2),(2,3),(2,4),               -- Pemrograman Web
(3,3),(3,4),(3,5),(3,6);               -- Basis Data

INSERT INTO pertemuan (mata_kuliah_id, pertemuan_ke, tanggal, materi, created_at, updated_at) VALUES
(1, 1, '2026-11-02', 'Pengantar RPL & SDLC',       NOW(), NOW()),
(1, 2, '2026-11-09', 'Analisis Kebutuhan',         NOW(), NOW()),
(1, 3, '2026-11-16', 'Perancangan & UML',          NOW(), NOW()),
(2, 1, '2026-11-03', 'Dasar PHP & MVC',            NOW(), NOW()),
(3, 1, '2026-11-04', 'Pengantar Basis Data & ERD', NOW(), NOW());

INSERT INTO absensi (pertemuan_id, mahasiswa_id, status, keterangan, created_at, updated_at) VALUES
-- RPL pertemuan 1
(1,1,'hadir',NULL,               NOW(), NOW()),
(1,2,'hadir',NULL,               NOW(), NOW()),
(1,3,'sakit','Surat dokter',     NOW(), NOW()),
(1,4,'hadir',NULL,               NOW(), NOW()),
(1,5,'alpa', 'Tanpa keterangan', NOW(), NOW()),
(1,6,'hadir',NULL,               NOW(), NOW()),
-- RPL pertemuan 2
(2,1,'hadir',NULL,               NOW(), NOW()),
(2,2,'izin', 'Acara keluarga',   NOW(), NOW()),
(2,3,'hadir',NULL,               NOW(), NOW()),
(2,4,'hadir',NULL,               NOW(), NOW()),
(2,5,'hadir',NULL,               NOW(), NOW()),
(2,6,'hadir',NULL,               NOW(), NOW()),
-- RPL pertemuan 3
(3,1,'hadir',NULL,               NOW(), NOW()),
(3,2,'hadir',NULL,               NOW(), NOW()),
(3,3,'hadir',NULL,               NOW(), NOW()),
(3,4,'hadir',NULL,               NOW(), NOW()),
(3,5,'sakit','Demam',            NOW(), NOW()),
(3,6,'hadir',NULL,               NOW(), NOW()),
-- Pemrograman Web pertemuan 1
(4,1,'hadir',NULL,               NOW(), NOW()),
(4,2,'hadir',NULL,               NOW(), NOW()),
(4,3,'hadir',NULL,               NOW(), NOW()),
(4,4,'alpa', 'Tanpa keterangan', NOW(), NOW()),
-- Basis Data pertemuan 1
(5,3,'hadir',NULL,               NOW(), NOW()),
(5,4,'hadir',NULL,               NOW(), NOW()),
(5,5,'izin', 'Mengurus beasiswa',NOW(), NOW()),
(5,6,'hadir',NULL,               NOW(), NOW());

-- =====================================================================
-- QUERY UJI (opsional)
-- =====================================================================
-- SELECT * FROM v_rekap_matkul     WHERE mata_kuliah_id = 1;
-- SELECT * FROM v_rekap_pertemuan  WHERE mata_kuliah_id = 1;
-- Daftar mahasiswa + status untuk form pencatatan satu pertemuan (id=3):
-- SELECT m.id, m.nim, m.nama, a.status
-- FROM pertemuan pt
-- JOIN peserta_kuliah p ON p.mata_kuliah_id = pt.mata_kuliah_id
-- JOIN mahasiswa m ON m.id = p.mahasiswa_id
-- LEFT JOIN absensi a ON a.pertemuan_id = pt.id AND a.mahasiswa_id = m.id
-- WHERE pt.id = 3 ORDER BY m.nim;
