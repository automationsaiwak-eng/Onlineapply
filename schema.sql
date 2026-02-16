-- Database Schema for Government-Style Application Portal

CREATE DATABASE IF NOT EXISTS welfare_portal;
USE welfare_portal;

-- Table for Citizen/User Registration
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    cnic VARCHAR(15) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for Welfare Applications
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    income DECIMAL(10, 2) NOT NULL,
    employment_status VARCHAR(100) NOT NULL,
    documents VARCHAR(255), -- File path
    status ENUM('Pending', 'Under Review', 'Approved', 'Rejected') DEFAULT 'Pending',
    remarks TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table for Admin Credentials
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Initial Admin (optional, for demo)
-- INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$Y5nE7F9y6vYf.S/9.O8V9.uG8h0U1p2Q3R4S5T6U7V8W9X0Y1Z2');
