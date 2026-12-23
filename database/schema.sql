CREATE DATABASE IF NOT EXISTS milenial_digital_donasi
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE milenial_digital_donasi;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member','admin') NOT NULL DEFAULT 'member',
    points BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE topups (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    amount BIGINT UNSIGNED NOT NULL,
    proof_file VARCHAR(255) NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    note VARCHAR(255) NULL,
    verified_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verified_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (verified_by) REFERENCES users(id)
);

CREATE TABLE merchants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(80) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    merchant_id INT UNSIGNED NOT NULL,
    amount BIGINT UNSIGNED NOT NULL,
    seller_amount BIGINT UNSIGNED NOT NULL,
    cashback_amount BIGINT UNSIGNED NOT NULL,
    donation_amount BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (merchant_id) REFERENCES merchants(id)
);

CREATE TABLE donation_wallet (
    id TINYINT UNSIGNED PRIMARY KEY,
    balance BIGINT UNSIGNED NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO donation_wallet (id, balance) VALUES (1, 0);

INSERT INTO users (name, email, password_hash, role, points)
VALUES
('Bendahara Demo', 'admin@milenialdonasi.test', '$2y$10$3g8aM7o7Vv6o2H8v3Fh9Oe8p9WQ0b1n2J3K4L5M6N7O8P9Q0R1S2T3U4', 'admin', 0),
('Anggota Demo', 'anggota@milenialdonasi.test', '$2y$10$5b7aV9o8Uu6tR5qP4oN3mL2kJ1iH0gF9eD8cB7aA6zY5xW4vU3tS2', 'member', 250000);

INSERT INTO merchants (name, category, code) VALUES
('Warung Kaki Lima Sejahtera', 'Jajanan Kaki Lima', 'MD-WARUNG01'),
('Kopi Tengah Kota', 'Cafe', 'MD-CAFE01'),
('Sepeda Maju Jaya', 'Toko Sepeda', 'MD-SEPEDA01'),
('Sembako Berkah', 'Sembako', 'MD-SEMBAKO01');
