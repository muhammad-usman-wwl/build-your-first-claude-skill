CREATE DATABASE IF NOT EXISTS quicknotes;
USE quicknotes;

CREATE TABLE IF NOT EXISTS notes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(120) NOT NULL,
    body       TEXT NOT NULL,
    tag        VARCHAR(40)  NOT NULL DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
