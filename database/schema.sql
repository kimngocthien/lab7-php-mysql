CREATE DATABASE IF NOT EXISTS team_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE 
team_project; CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ); CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    member_id INT,
    status ENUM('Chưa làm', 'Đang làm', 'Hoàn thành')
        NOT NULL DEFAULT 'Chưa làm',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id)
        REFERENCES members(id)
        ON DELETE SET NULL
);
