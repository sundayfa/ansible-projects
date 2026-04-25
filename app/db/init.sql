-- Schema only. Data seeded by web/src/includes/seed.php on first request
-- (to ensure bcrypt hashes are compatible with password_verify()).

CREATE DATABASE IF NOT EXISTS vulnlab;
USE vulnlab;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','moderator','admin') NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT 'default.png',
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    body TEXT,
    author VARCHAR(64),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stage VARCHAR(64) NOT NULL,
    level TINYINT NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    content TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64),
    ip VARCHAR(64),
    success TINYINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
