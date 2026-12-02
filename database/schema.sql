CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kelurahan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  distrik VARCHAR(100) NOT NULL,
  geojson_key VARCHAR(100) NULL,                -- properti pencocok pada GeoJSON
  geometry_json LONGTEXT NULL,                  -- Polygon/MultiPolygon, NULL = belum ada batas
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),  -- penanda versi cache peta
  UNIQUE KEY uq_nama_distrik (nama, distrik)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rekap_curas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kelurahan_id INT NOT NULL,
  tahun SMALLINT NOT NULL,
  jumlah_kasus INT UNSIGNED NOT NULL,
  bulan_data TINYINT UNSIGNED NOT NULL DEFAULT 12,   -- kurang dari 12 untuk tahun berjalan
  updated_at DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uq_kel_tahun (kelurahan_id, tahun),
  FOREIGN KEY (kelurahan_id) REFERENCES kelurahan(id) ON DELETE CASCADE,
  CHECK (bulan_data BETWEEN 1 AND 12)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE proses_clustering (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  k TINYINT NOT NULL,
  seed INT NOT NULL,
  silhouette DECIMAL(6,4) NULL,
  wcss DECIMAL(12,6) NULL,
  iterasi SMALLINT NULL,
  status ENUM('berjalan','berhasil','gagal') NOT NULL,
  langkah TINYINT NOT NULL DEFAULT 0,           -- langkah terakhir yang dicapai, 1 sampai 5
  pesan_error VARCHAR(255) NULL,
  elbow_json TEXT NULL,                         -- WCSS untuk K = 1..6
  centroid_json TEXT NULL,                      -- centroid ternormalisasi dan kategori
  silhouette_cluster_json TEXT NULL,
  is_aktif TINYINT(1) NOT NULL DEFAULT 0,       -- hanya satu baris aktif dipakai peta publik
  mulai DATETIME NOT NULL,
  selesai DATETIME NULL,
  FOREIGN KEY (admin_id) REFERENCES admin(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hasil_clustering (
  id INT AUTO_INCREMENT PRIMARY KEY,
  proses_id INT NOT NULL,
  kelurahan_id INT NOT NULL,
  x1 DECIMAL(10,4),
  x2 DECIMAL(10,4),
  x3 DECIMAL(10,4),
  x4 DECIMAL(10,4),
  n1 DECIMAL(8,6),                              -- n1..n4 nilai ternormalisasi
  n2 DECIMAL(8,6),
  n3 DECIMAL(8,6),
  n4 DECIMAL(8,6),
  cluster TINYINT NOT NULL,                     -- indeks cluster 0..K-1
  kategori ENUM('Rendah','Sedang','Tinggi') NOT NULL,
  silhouette DECIMAL(6,4) NULL,
  UNIQUE KEY uq_proses_kel (proses_id, kelurahan_id),
  FOREIGN KEY (proses_id) REFERENCES proses_clustering(id) ON DELETE CASCADE,
  FOREIGN KEY (kelurahan_id) REFERENCES kelurahan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
