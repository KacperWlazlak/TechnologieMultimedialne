-- Wykonać wyłącznie w bazie z4. Nie usuwa istniejących danych.
USE z4;
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS user_avatars (
    user_id INT NOT NULL PRIMARY KEY,
    filename VARCHAR(100) NOT NULL DEFAULT 'default.svg',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS goscieportalu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ipaddress VARCHAR(45) NOT NULL,
    datetime DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    browser VARCHAR(255), screen_resolution VARCHAR(30), window_resolution VARCHAR(30),
    color_depth INT, cookies_enabled BOOLEAN, java_enabled BOOLEAN, language VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS domeny (
    id INT AUTO_INCREMENT PRIMARY KEY,
    host TEXT NOT NULL, port INT NOT NULL, user_id INT NOT NULL,
    errors INT NOT NULL DEFAULT 0, failure DATETIME DEFAULT NULL,
    total_errors INT NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
