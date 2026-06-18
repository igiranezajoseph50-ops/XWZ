-- XWZ School - Student Registration System (SRS)
-- Database Schema

CREATE DATABASE IF NOT EXISTS srs_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE srs_db;

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'registrar', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Students table (registration records)
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    course VARCHAR(200) NOT NULL,
    year INT NOT NULL,
    contact VARCHAR(50) NOT NULL,
    email VARCHAR(255),
    registered_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (registered_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Registration statistics tracking table
CREATE TABLE IF NOT EXISTS registration_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    action ENUM('created', 'updated', 'deleted') NOT NULL,
    performed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insert default admin user (password: Admin@123)
INSERT INTO users (first_name, last_name, email, password, role) VALUES
('System', 'Admin', 'admin@xwzschool.com', '$2y$12$LJ3m4yS8x8VXqJKFQmW8EeFLaHm3mZGbGxVxVxVxVxVxVxVxVxVx', 'admin');
-- Note: The password hash will be regenerated properly via PHP
