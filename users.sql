-- Users table for Book Library System authentication
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Optional: Insert a default test user (password: admin123)
-- Password is hashed using PHP password_hash() with PASSWORD_DEFAULT
-- Run this after setting up the table if you want a ready-to-use account:
-- INSERT INTO users (username, password) VALUES ('admin', '$2y$10$examplehashedpassword');
