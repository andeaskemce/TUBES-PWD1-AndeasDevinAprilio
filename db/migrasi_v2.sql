-- Jalankan sekali di phpMyAdmin (database tubes_anime).

USE tubes_anime;

-- Status Upcoming untuk anime yang akan rilis
ALTER TABLE anime MODIFY status ENUM('Ongoing','Completed','Upcoming') NOT NULL DEFAULT 'Ongoing';

-- Pengaturan tampilan (warna/gambar latar Segera Tayang)
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(60) PRIMARY KEY,
    setting_value TEXT NULL
) ENGINE=InnoDB;

-- Favorit pengunjung (berdasarkan ID browser)
CREATE TABLE IF NOT EXISTS favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    visitor_id CHAR(32) NOT NULL,
    anime_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_favorite (visitor_id, anime_id),
    CONSTRAINT fk_favorite_anime FOREIGN KEY (anime_id) REFERENCES anime(id) ON DELETE CASCADE
) ENGINE=InnoDB;
