-- SOUND Music Platform - Database Schema
-- Import via phpMyAdmin or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS sound_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sound_db;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS playlist_songs;
DROP TABLE IF EXISTS playlists;
DROP TABLE IF EXISTS songs;
DROP TABLE IF EXISTS videos;
DROP TABLE IF EXISTS albums;
DROP TABLE IF EXISTS artists;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Users (unique USERID for each member)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userid VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories: Year, Artist label, Album, Genre, etc.
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    type ENUM('year', 'artist', 'album', 'genre', 'other') NOT NULL DEFAULT 'genre',
    description VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Artists (performers)
CREATE TABLE artists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    bio TEXT,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Albums
CREATE TABLE albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    artist_id INT NOT NULL,
    year_category_id INT DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE CASCADE,
    FOREIGN KEY (year_category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Songs
CREATE TABLE songs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    artist_id INT NOT NULL,
    album_id INT DEFAULT NULL,
    category_id INT DEFAULT NULL,
    file_path VARCHAR(255) NOT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    duration_seconds INT DEFAULT 0,
    is_new TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE CASCADE,
    FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Videos
CREATE TABLE videos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    artist_id INT NOT NULL,
    category_id INT DEFAULT NULL,
    file_path VARCHAR(255) NOT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    views INT NOT NULL DEFAULT 0,
    is_new TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Playlists
CREATE TABLE playlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    user_id INT NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE playlist_songs (
    playlist_id INT NOT NULL,
    song_id INT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    PRIMARY KEY (playlist_id, song_id),
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
    FOREIGN KEY (song_id) REFERENCES songs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Reviews & ratings (music or video)
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_type ENUM('song', 'video') NOT NULL,
    item_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_review (user_id, item_type, item_id)
) ENGINE=InnoDB;

-- ========== SAMPLE DATA ==========

-- Login: admin@sound.com / admin123  |  ali@example.com / user123  |  sara@example.com / user123
INSERT INTO users (userid, full_name, address, phone, email, password, role) VALUES
('ADM00001', 'Sound Admin', '123 Admin Street, Karachi', '+923001000001', 'admin@sound.com', '$2y$10$3SFfgawATgFhXuov3L2QDuSnCaDvIMQ9rHjAf4QPWMTbdRiszAbqC', 'admin'),
('USR00001', 'Ali Khan', '45 Garden Road, Lahore', '+923001234567', 'ali@example.com', '$2y$10$IGjRWJpAbf8dZ7rzEcSBN.jgfJBQXDquyc/onybaqpuGDN4Apc2Ye', 'user'),
('USR00002', 'Sara Ahmed', '12 Mall Avenue, Islamabad', '+923009876543', 'sara@example.com', '$2y$10$IGjRWJpAbf8dZ7rzEcSBN.jgfJBQXDquyc/onybaqpuGDN4Apc2Ye', 'user');

INSERT INTO categories (name, type, description) VALUES
('2024', 'year', 'Release year 2024'),
('2023', 'year', 'Release year 2023'),
('Pop', 'genre', 'Pop music'),
('Rock', 'genre', 'Rock music'),
('Electronic', 'genre', 'Electronic dance'),
('Hip Hop Essentials', 'album', 'Curated album category'),
('Indie Collection', 'album', 'Indie album category');

INSERT INTO artists (name, bio, image, category_id) VALUES
('Aurora Wave', 'Electronic producer from Berlin', 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400', 5),
('Neon Flux', 'Synthwave artist', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400', 5),
('Velvet Echo', 'Indie pop vocalist', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400', 3);

INSERT INTO albums (title, artist_id, year_category_id, cover_image) VALUES
('Midnight Dreams', 1, 1, 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=400'),
('Electric Nights', 2, 1, 'https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=400'),
('Falling Apart', 3, 2, 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=400');

INSERT INTO songs (title, artist_id, album_id, category_id, file_path, cover_image, duration_seconds, is_new, created_at) VALUES
('Midnight Dreams', 1, 1, 5, 'uploads/audio/sample1.mp3', 'https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?w=400', 210, 1, NOW()),
('Electric Nights', 2, 2, 5, 'uploads/audio/sample2.mp3', 'https://images.unsplash.com/photo-1571330735066-03aaa9429d89?w=400', 195, 1, NOW()),
('Falling Apart', 3, 3, 3, 'uploads/audio/sample3.mp3', 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=400', 240, 0, DATE_SUB(NOW(), INTERVAL 14 DAY));

INSERT INTO videos (title, artist_id, category_id, file_path, thumbnail, views, is_new, created_at) VALUES
('Live Music Festival 2024', 1, 3, 'uploads/video/sample1.mp4', 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=600', 4200000, 1, NOW()),
('Studio Session: Neon Flux', 2, 5, 'uploads/video/sample2.mp4', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=600', 1800000, 1, NOW()),
('Acoustic Sessions Vol. 1', 3, 4, 'uploads/video/sample3.mp4', 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=600', 950000, 0, DATE_SUB(NOW(), INTERVAL 10 DAY));

INSERT INTO playlists (name, user_id, description, cover_image) VALUES
('Chill Vibes', 2, 'Relaxing evening tracks', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=400'),
('Workout Beats', 2, 'High energy playlist', 'https://images.unsplash.com/photo-1526478806334-5fd488fcaabc?w=400'),
('Ali Favorites', 2, 'Personal favorites', 'https://images.unsplash.com/photo-1488376739361-ed24c9beb6d0?w=400');

INSERT INTO playlist_songs (playlist_id, song_id, sort_order) VALUES
(1, 1, 1), (1, 3, 2),
(2, 2, 1),
(3, 1, 1), (3, 2, 2), (3, 3, 3);

INSERT INTO reviews (user_id, item_type, item_id, rating, comment) VALUES
(2, 'song', 1, 5, 'Amazing track, love the beat!'),
(2, 'video', 1, 4, 'Great live performance quality.'),
(3, 'song', 2, 5, 'Perfect for late night drives.');
