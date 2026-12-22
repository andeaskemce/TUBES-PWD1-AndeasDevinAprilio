CREATE DATABASE IF NOT EXISTS tubes_anime
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tubes_anime;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS anime (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    release_year SMALLINT UNSIGNED NOT NULL,
    rating DECIMAL(3,1) NOT NULL DEFAULT 0.0,
    status ENUM('Ongoing','Completed','Upcoming') NOT NULL DEFAULT 'Ongoing',
    poster VARCHAR(255) NOT NULL DEFAULT 'poster-1.svg',
    video_url VARCHAR(500) DEFAULT NULL,
    synopsis TEXT DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_anime_title (title),
    INDEX idx_anime_status (status),
    INDEX idx_anime_featured (is_featured)
) ENGINE=InnoDB;

-- Akun awal untuk praktikum. Ganti password setelah berhasil login.
INSERT INTO admins (username, password, name)
SELECT 'admin', '$2y$12$XdZT1kChcQkPGfBirqgRYOvq23hSPLydQ9omZ.iVb/mSiS0VE/BGK', 'Administrator'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username = 'admin');

-- Contoh data awal. Dijalankan hanya jika tabel anime masih kosong.
INSERT INTO anime (title, genre, release_year, rating, status, poster, synopsis, is_featured)
SELECT * FROM (
    SELECT 'Frieren: Beyond Journey''s End' AS title, 'Adventure, Fantasy' AS genre, 2023 AS release_year, 9.3 AS rating, 'Completed' AS status, 'poster-1.svg' AS poster, 'Petualangan seorang penyihir elf setelah perjalanan sang pahlawan berakhir.' AS synopsis, 1 AS is_featured
    UNION ALL SELECT 'Jujutsu Kaisen', 'Action, Supernatural', 2020, 8.6, 'Ongoing', 'poster-2.svg', 'Kisah para penyihir yang menghadapi kutukan berbahaya.', 1
    UNION ALL SELECT 'Demon Slayer', 'Action, Fantasy', 2019, 8.5, 'Completed', 'poster-3.svg', 'Perjalanan pembasmi iblis untuk menyelamatkan keluarganya.', 0
) AS sample
WHERE NOT EXISTS (SELECT 1 FROM anime LIMIT 1);
