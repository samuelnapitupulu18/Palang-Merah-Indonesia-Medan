-- Skema database PMI Medan (contoh lengkap)

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('member', 'staff', 'admin') NOT NULL DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    golongan_darah ENUM('A','B','AB','O') NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tgl_donor_terakhir DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE blood_stocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    golongan_darah ENUM('A','B','AB','O') NOT NULL,
    rhesus ENUM('+','-') NOT NULL,
    jumlah_kantong INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instansi VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    ringkasan TEXT NOT NULL,
    isi LONGTEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    penulis VARCHAR(100) DEFAULT 'PMI Kota Medan',
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_published TINYINT(1) DEFAULT 1
);

CREATE TABLE hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    alamat TEXT NOT NULL,
    telepon VARCHAR(30) DEFAULT NULL,
    koordinat VARCHAR(100) DEFAULT NULL,
    tipe VARCHAR(100) DEFAULT NULL
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subjek VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0
);

-- Contoh akun admin awal (GANTI password sesuai kebutuhan)
INSERT INTO users (username, password, role)
VALUES ('admin@pmi-medan.local', 'admin123', 'admin');

-- Contoh data awal stok darah (sesuaikan jumlah sesuai kebutuhan nyata)
INSERT INTO blood_stocks (golongan_darah, rhesus, jumlah_kantong) VALUES
('A',  '+', 24),
('A',  '-', 8),
('B',  '+', 30),
('B',  '-', 6),
('AB', '+', 12),
('AB', '-', 4),
('O',  '+', 40),
('O',  '-', 10);

-- Contoh jadwal kegiatan donor (mobile unit)
INSERT INTO schedules (instansi, alamat, tanggal, jam_mulai, jam_selesai) VALUES
('RSUD Dr. Pirngadi Medan', 'Jl. Prof. H.M. Yamin SH No. 47, Medan', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00', '13:00'),
('Kantor Walikota Medan', 'Jl. Kapten Maulana Lubis No.2, Medan', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '08:30', '12:00'),
('Universitas Negeri Medan', 'Jl. Willem Iskandar Pasar V, Medan Estate', DATE_ADD(CURDATE(), INTERVAL 17 DAY), '09:00', '14:00');

-- Contoh artikel awal
INSERT INTO articles (judul, slug, ringkasan, isi, penulis, is_published) VALUES
(
  'Pentingnya Donor Darah Rutin untuk Kesehatan',
  'pentingnya-donor-darah-rutin',
  'Donor darah tidak hanya menyelamatkan nyawa orang lain, tetapi juga memberikan manfaat kesehatan bagi pendonor. Berikut penjelasan lengkapnya.',
  'Donor darah merupakan salah satu tindakan kemanusiaan yang paling sederhana namun berdampak besar.\n\n' ||
  'Dengan satu kantong darah, Anda dapat membantu beberapa pasien sekaligus melalui pemisahan komponen darah (sel darah merah, trombosit, dan plasma).\n\n' ||
  'Bagi pendonor, donor darah rutin dapat membantu memantau kesehatan secara berkala karena setiap kali donor dilakukan pemeriksaan awal oleh petugas.\n\n' ||
  'Mari jadikan donor darah sebagai gaya hidup sehat dan bentuk solidaritas sosial bagi sesama.',
  'PMI Kota Medan',
  1
);

-- Contoh daftar rumah sakit mitra
INSERT INTO hospitals (nama, alamat, telepon, tipe) VALUES
('RSUP H. Adam Malik', 'Jl. Bunga Lau No.17, Medan Tuntungan, Medan', '061-8360143', 'RSUP'),
('RSUD Dr. Pirngadi Medan', 'Jl. Prof. H.M. Yamin SH No. 47, Medan', '061-4566045', 'RSUD'),
('RSU Mitra Medika', 'Jl. KL Yos Sudarso KM 7,3 Tanjung Mulia, Medan', '061-6640513', 'RS Swasta');

