-- Session Security Demo Database
-- This database demonstrates secure vs insecure session management

CREATE DATABASE IF NOT EXISTS session_db;
USE session_db;

-- Users table with security tracking
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL,
    last_failed_login TIMESTAMP NULL
);

-- Sample users for testing
-- username: admin
-- password: admin
INSERT INTO users (username, password_hash, email) VALUES (
    'admin',
    '$2y$10$uoaOai2YZqIPSiClzN1ybO91hRtwvwg.kvLfAITUNXApFOqmGDIAS',
    'admin@example.com'
);

-- username: user
-- password: user
INSERT INTO users (username, password_hash, email) VALUES (
    'user',
    '$2y$10$uoaOai2YZqIPSiClzN1ybO91hRtwvwg.kvLfAITUNXApFOqmGDIAS',
    'user@example.com'
);

-- username: test
-- password: Test123$
INSERT INTO users (username, password_hash, email) VALUES (
    'test',
    '$2y$10$uoaOai2YZqIPSiClzN1ybO91hRtwvwg.kvLfAITUNXApFOqmGDIAS',
    'test@example.com'
);

-- username: test2
-- pass: Test2$$$