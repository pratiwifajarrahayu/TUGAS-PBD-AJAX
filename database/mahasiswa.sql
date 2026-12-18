-- ============================================================
-- Tabel mahasiswa untuk database db_unique
-- Aman dijalankan berulang: tidak menimpa tabel/data yang sudah ada.
-- Kolom disesuaikan dengan yang dipakai Dashboard.php (nim, nama,
-- email, prodi, kelas, status, alamat, created_at).
-- Fitur AJAX hanya memakai kolom: id, nim, nama, email.
-- ============================================================
CREATE DATABASE IF NOT EXISTS db_unique CHARACTER SET utf8 COLLATE utf8_general_ci;
USE db_unique;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nim        VARCHAR(20)  NOT NULL,
    nama       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    prodi      VARCHAR(100) NOT NULL DEFAULT '',
    kelas      VARCHAR(20)  NOT NULL DEFAULT '',
    status     VARCHAR(20)  NOT NULL DEFAULT 'Aktif',
    alamat     VARCHAR(255) NOT NULL DEFAULT '',
    created_at DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Data awal (hanya diisi bila tabel masih kosong)
INSERT INTO mahasiswa (nim, nama, email, prodi, kelas, status, created_at)
SELECT * FROM (
    SELECT '24111100034' AS nim, 'Pratiwi Fajar Rahayu' AS nama, 'pratiwi@email.com' AS email, 'Informatika' AS prodi, '2' AS kelas, 'Aktif' AS status, NOW() AS created_at
    UNION ALL SELECT '24111100001', 'Kim Mingyu',      'mingyu@email.com',  'Informatika',     '2', 'Cuti',  NOW()
    UNION ALL SELECT '2411100003',  'Lee Chan',        'chan@email.com',    'Teknik Industri', '2', 'Aktif', NOW()
    UNION ALL SELECT '2411100004',  'Lee Dokyeom',     'dokyeom@email.com', 'Informatika',     '2', 'Lulus', NOW()
    UNION ALL SELECT '2411111005',  'Mahasiswa Lima',  'lima@email.com',    'Sistem Informasi','2', 'Aktif', NOW()
    UNION ALL SELECT '2411100006',  'Fitri Handayani', 'fitri@email.com',   'Teknik Industri', '2', 'Cuti',  NOW()
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM mahasiswa);
