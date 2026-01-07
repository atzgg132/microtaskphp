-- Database Schema for Micro-Task Delegation System

CREATE DATABASE IF NOT EXISTS microtask_db;
USE microtask_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role ENUM('manager', 'member') NOT NULL,
    reliability_score INT DEFAULT 100,
    INDEX (role)
);

-- Tasks Table
CREATE TABLE IF NOT EXISTS tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    estimated_minutes INT NOT NULL,
    priority ENUM('low', 'medium', 'high') NOT NULL,
    expiry_at DATETIME NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_archived BOOLEAN DEFAULT FALSE,
    INDEX (expiry_at),
    FOREIGN KEY (created_by) REFERENCES users(user_id)
);

-- Task Assignments Table
CREATE TABLE IF NOT EXISTS task_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    started_at DATETIME NULL,
    completed_at DATETIME NULL,
    completion_comment TEXT NULL, 
    status ENUM('active', 'completed', 'expired', 'rejected') DEFAULT 'active',
    UNIQUE(task_id, user_id),
    INDEX (status),
    FOREIGN KEY (task_id) REFERENCES tasks(task_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Task Reviews Table
CREATE TABLE IF NOT EXISTS task_reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    reviewed_by INT NOT NULL,
    decision ENUM('accepted', 'rejected') NOT NULL,
    comment TEXT NULL,
    reviewed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assignment_id) REFERENCES task_assignments(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(user_id)
);

-- Seed Data
INSERT INTO users (name, role, reliability_score) VALUES 
('Alice Manager', 'manager', 100),
('Bob Member', 'member', 100),
('Charlie Member', 'member', 100),
('Dave Member', 'member', 100);
