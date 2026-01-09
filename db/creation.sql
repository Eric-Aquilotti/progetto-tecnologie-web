-- Database creation script for Lost and Found (Oggetti Smarriti)
DROP DATABASE IF EXISTS lost_found_db;
CREATE DATABASE IF NOT EXISTS lost_found_db;
USE lost_found_db;

-- 1. Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Found Items (Segnalazioni)
-- Items reported AS FOUND by a user (or admin).
CREATE TABLE IF NOT EXISTS found_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    location_found VARCHAR(100) NOT NULL,
    current_location VARCHAR(100) NOT NULL,
    photo_path VARCHAR(255),
    date_found DATETIME NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'claimed', 'matched') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Lost Items (Reclami)
-- Items reported AS LOST by a user who wants to find them.
CREATE TABLE IF NOT EXISTS lost_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    location_lost VARCHAR(100),
    photo_path VARCHAR(255),
    date_lost DATETIME NOT NULL,
    status ENUM('open', 'matched', 'resolved') NOT NULL DEFAULT 'open',
    found_item_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (found_item_id) REFERENCES found_items(id) ON DELETE SET NULL,
    UNIQUE (found_item_id)
);

-- 4. Claims for Unclaimed Items (> 6 months)
-- When a user requests an item from the "Unclaimed" public list.
CREATE TABLE IF NOT EXISTS public_claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    found_item_id INT NOT NULL,
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (found_item_id) REFERENCES found_items(id) ON DELETE CASCADE
);

-- 5. Rejected Matches (History of rejected admin matches)
CREATE TABLE IF NOT EXISTS rejected_matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lost_item_id INT NOT NULL,
    found_item_id INT NOT NULL,
    rejected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lost_item_id) REFERENCES lost_items(id) ON DELETE CASCADE,
    FOREIGN KEY (found_item_id) REFERENCES found_items(id) ON DELETE CASCADE,
    UNIQUE (lost_item_id, found_item_id)
);

-- Insert Default Admin
-- Password is 'password'
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@unibo.it', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
