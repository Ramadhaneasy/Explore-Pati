-- Explore Pati Full Stack Database
-- Alternatif manual jika tidak memakai migration.
-- Rekomendasi utama tetap: php artisan migrate --seed

CREATE DATABASE IF NOT EXISTS explore_pati CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE explore_pati;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS galleries;
DROP TABLE IF EXISTS destinations;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS cache_locks;
DROP TABLE IF EXISTS cache;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS job_batches;
DROP TABLE IF EXISTS failed_jobs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(255) NOT NULL DEFAULT 'user',
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  photo VARCHAR(255) NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'active',
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_reset_tokens (
  email VARCHAR(255) NOT NULL PRIMARY KEY,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sessions (
  id VARCHAR(255) NOT NULL PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  INDEX sessions_user_id_index (user_id),
  INDEX sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cache (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  value MEDIUMTEXT NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cache_locks (
  `key` VARCHAR(255) NOT NULL PRIMARY KEY,
  owner VARCHAR(255) NOT NULL,
  expiration INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  queue VARCHAR(255) NOT NULL,
  payload LONGTEXT NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL,
  reserved_at INT UNSIGNED NULL,
  available_at INT UNSIGNED NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  INDEX jobs_queue_index (queue)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE job_batches (
  id VARCHAR(255) NOT NULL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids LONGTEXT NOT NULL,
  options MEDIUMTEXT NULL,
  cancelled_at INT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE failed_jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  uuid VARCHAR(255) NOT NULL UNIQUE,
  connection TEXT NOT NULL,
  queue TEXT NOT NULL,
  payload LONGTEXT NOT NULL,
  exception LONGTEXT NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  icon VARCHAR(10) NULL,
  description VARCHAR(255) NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destinations (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  short_description VARCHAR(255) NOT NULL,
  description LONGTEXT NOT NULL,
  address VARCHAR(255) NOT NULL,
  district VARCHAR(255) NOT NULL,
  main_image VARCHAR(255) NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'active',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT destinations_category_id_foreign FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE galleries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  destination_id BIGINT UNSIGNED NULL,
  title VARCHAR(255) NOT NULL,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(255) NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT galleries_destination_id_foreign FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  destination_id BIGINT UNSIGNED NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  comment TEXT NOT NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY reviews_user_destination_unique (user_id, destination_id),
  CONSTRAINT reviews_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT reviews_destination_id_foreign FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE favorites (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  destination_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY favorites_user_destination_unique (user_id, destination_id),
  CONSTRAINT favorites_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT favorites_destination_id_foreign FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NULL,
  subject VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(255) NOT NULL DEFAULT 'new',
  reply_message TEXT NULL,
  replied_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activities (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  type VARCHAR(255) NOT NULL,
  description VARCHAR(255) NOT NULL,
  destination_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT activities_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT activities_destination_id_foreign FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (id, name, email, password, role, phone, address, status, created_at, updated_at) VALUES
(1, 'Administrator Explore Pati', 'admin@explorepati.test', '$2y$12$zCLWXT84yXIIKDvy2tgPSuyKfTxdc/FJ5eQdjBL39wgR7DO6U1FPe', 'admin', NULL, NULL, 'active', NOW(), NOW()),
(2, 'User Demo Explore Pati', 'user@explorepati.test', '$2y$12$zCLWXT84yXIIKDvy2tgPSuyKfTxdc/FJ5eQdjBL39wgR7DO6U1FPe', 'user', '081200002026', 'Pati, Jawa Tengah', 'active', NOW(), NOW());

INSERT INTO categories (id, name, slug, icon, description, status, created_at, updated_at) VALUES
(1, 'Alam', 'alam', '🌿', 'Waduk, kebun, bukit, hutan, dan suasana hijau.', 'active', NOW(), NOW()),
(2, 'Pantai', 'pantai', '🌊', 'Destinasi pesisir utara dengan panorama laut.', 'active', NOW(), NOW()),
(3, 'Religi', 'religi', '🕌', 'Tempat ibadah dan wisata bernilai sejarah spiritual.', 'active', NOW(), NOW()),
(4, 'Kuliner', 'kuliner', '🍲', 'Makanan khas Pati dan pengalaman rasa lokal.', 'active', NOW(), NOW()),
(5, 'Rekreasi', 'rekreasi', '🎡', 'Tempat santai keluarga dan kegiatan edukatif.', 'active', NOW(), NOW()),
(6, 'Sejarah', 'sejarah', '🏛️', 'Warisan lokal, cerita daerah, dan bangunan bersejarah.', 'active', NOW(), NOW()),
(7, 'Edukasi', 'edukasi', '📚', 'Wisata belajar untuk pelajar dan keluarga.', 'active', NOW(), NOW());

INSERT INTO destinations (id, category_id, name, slug, short_description, description, address, district, main_image, status, is_featured, created_at, updated_at) VALUES
(1,1,'Waduk Gunung Rowo','waduk-gunung-rowo','Waduk tenang dengan panorama hijau yang cocok untuk wisata keluarga dan foto sore hari.','Waduk Gunung Rowo menawarkan suasana alam yang tenang, udara segar, dan pemandangan perbukitan. Destinasi ini cocok untuk pengunjung yang ingin bersantai, berfoto, atau menikmati suasana Pati bagian utara dengan ritme perjalanan yang ringan.','Jl. Raya Gunung Rowo, Gembong, Pati','Gembong','assets/images/waduk-gunung-rowo.jpg','active',1,NOW(),NOW()),
(2,2,'Pantai Banyutowo','pantai-banyutowo','Pantai pesisir utara dengan suasana santai dan kuliner laut.','Pantai Banyutowo menjadi pilihan wisata pesisir untuk menikmati udara laut, sunrise, dan aktivitas masyarakat sekitar. Pengunjung dapat menikmati suasana pantai yang sederhana, ramah keluarga, dan mudah dijadikan tujuan singkat saat berwisata ke wilayah Dukuhseti.','Banyutowo, Dukuhseti, Pati','Dukuhseti','assets/images/pantai-banyutowo.jpg','active',1,NOW(),NOW()),
(3,5,'Goa Pancur','goa-pancur','Wisata goa alam dengan nuansa petualangan dan area keluarga.','Goa Pancur menghadirkan pengalaman wisata alam berbasis goa yang menarik untuk pengunjung muda dan keluarga. Lingkungannya cocok untuk rekreasi ringan, pembelajaran alam, serta eksplorasi destinasi lokal yang memiliki karakter berbeda dari wisata pantai.','Jimbaran, Kayen, Pati','Kayen','assets/images/goa-pancur.jpg','active',1,NOW(),NOW()),
(4,1,'Agrowisata Jollong','agrowisata-jollong','Agrowisata perkebunan dengan udara sejuk dan lanskap hijau.','Agrowisata Jollong dikenal dengan suasana perkebunan dan udara dataran tinggi yang lebih sejuk. Tempat ini cocok untuk rekreasi keluarga, kegiatan foto, edukasi pertanian, dan perjalanan santai di kawasan Gembong.','Jollong, Sitiluhur, Gembong, Pati','Gembong','assets/images/jollong.jpg','active',1,NOW(),NOW()),
(5,1,'Hutan Pinus Pangonan','hutan-pinus-pangonan','Hutan pinus dengan suasana teduh untuk healing dan foto.','Hutan Pinus Pangonan menawarkan suasana teduh, jalur santai, dan spot foto bernuansa alam. Destinasi ini dapat menjadi pilihan bagi wisatawan yang mencari tempat sejuk tanpa harus melakukan perjalanan terlalu berat.','Pangonan, Tlogowungu, Pati','Tlogowungu','assets/images/hutan-pinus.jpg','active',0,NOW(),NOW()),
(6,3,'Masjid Agung Pati','masjid-agung-pati','Ikon religi dan pusat kegiatan masyarakat di kawasan kota.','Masjid Agung Pati menjadi salah satu ikon religi yang mudah dijangkau di pusat kota. Destinasi ini cocok untuk wisata religi, singgah ibadah, serta mengenal suasana sosial masyarakat Pati di kawasan perkotaan.','Pusat Kota Pati, Jawa Tengah','Pati Kota','assets/images/masjid-agung.jpg','active',0,NOW(),NOW()),
(7,4,'Nasi Gandul Pati','nasi-gandul-pati','Kuliner khas Pati dengan cita rasa gurih dan identitas lokal kuat.','Nasi Gandul merupakan kuliner khas Pati yang sering dicari wisatawan. Menu ini memiliki rasa gurih khas dan menjadi pengalaman kuliner penting ketika mengunjungi Pati, terutama bagi pengunjung dari luar daerah.','Kawasan kuliner Pati Kota','Pati Kota','assets/images/nasi-gandul.jpg','active',1,NOW(),NOW()),
(8,7,'Peta Wisata Pati','peta-wisata-pati','Panduan visual untuk mengenal sebaran wisata Pati.','Peta wisata membantu pengunjung memahami sebaran destinasi di Kabupaten Pati. Fitur ini dapat dikembangkan menjadi rekomendasi rute dan titik tujuan wisata sesuai kategori pilihan.','Kabupaten Pati, Jawa Tengah','Pati','assets/images/map-pati.jpg','active',0,NOW(),NOW());

INSERT INTO galleries (destination_id, title, image, caption, status, created_at, updated_at) SELECT id, CONCAT(name, ' - Foto Utama'), main_image, short_description, 'active', NOW(), NOW() FROM destinations;
INSERT INTO reviews (user_id, destination_id, rating, comment, status, created_at, updated_at) VALUES
(2,1,5,'Destinasi ini menarik untuk dikunjungi. Informasinya membantu saya menentukan rencana perjalanan di Pati.','approved',NOW(),NOW()),
(2,2,4,'Pantainya cocok untuk perjalanan santai dan kuliner laut.','approved',NOW(),NOW()),
(2,3,5,'Tempatnya punya karakter alam yang berbeda dan cocok untuk keluarga.','approved',NOW(),NOW());
INSERT INTO favorites (user_id, destination_id, created_at, updated_at) VALUES (2,1,NOW(),NOW()),(2,2,NOW(),NOW()),(2,3,NOW(),NOW());
INSERT INTO contact_messages (name, email, phone, subject, message, status, created_at, updated_at) VALUES ('Pengunjung Demo','pengunjung@example.com','081234567890','Rekomendasi wisata keluarga','Saya ingin rekomendasi wisata keluarga di Pati untuk perjalanan satu hari.','new',NOW(),NOW());
INSERT INTO activities (user_id, type, description, destination_id, created_at, updated_at) VALUES
(2,'seed_activity','Menyimpan Waduk Gunung Rowo ke favorit',1,NOW(),NOW()),
(2,'seed_activity','Menyimpan Pantai Banyutowo ke favorit',2,NOW(),NOW()),
(2,'seed_activity','Menyimpan Goa Pancur ke favorit',3,NOW(),NOW());

SET FOREIGN_KEY_CHECKS=1;
