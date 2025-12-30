-- =============================================
-- Fitness Pro Gym - Database Setup
-- =============================================
-- Run this file in phpMyAdmin or MySQL CLI to setup the database

-- Create Database
CREATE DATABASE IF NOT EXISTS fitness_pro_gym;
USE fitness_pro_gym;

-- Create Members Table
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    fathername VARCHAR(100),
    age INT NOT NULL,
    dob DATE,
    gender ENUM('male', 'female') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    address TEXT,
    membership_plan ENUM('basic', 'standard', 'premium', 'annual') NOT NULL,
    preferred_shift ENUM('morning', 'afternoon', 'evening'),
    fitness_goals ENUM('weightloss', 'muscle', 'fitness', 'strength', 'flexibility'),
    health_conditions TEXT,
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    member_id VARCHAR(20) UNIQUE,
    status ENUM('pending', 'active', 'inactive', 'expired') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    membership_start DATE,
    membership_end DATE,
    UNIQUE KEY unique_email (email),
    UNIQUE KEY unique_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create Admin Table (Optional - for future admin panel)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    email VARCHAR(100),
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, fullname, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@fitnesspro.com', 'admin');

-- Create Contact Messages Table (Optional - for contact form)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (Optional - for testing)
-- Uncomment below to insert sample member
/*
INSERT INTO members (
    fullname, fathername, age, dob, gender, phone, email, address,
    membership_plan, preferred_shift, fitness_goals, health_conditions,
    password, member_id, status, membership_start, membership_end
) VALUES (
    'Hassan Abbas', 'Abbas Ali', 25, '1999-01-15', 'male', '0300-1234567', 'hassan@example.com', 
    'Near Lal Masjid, Sukkur', 'premium', 'morning', 'muscle', 'None',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'FPG20240001', 
    'active', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 MONTH)
);
*/

-- =============================================
-- Instructions:
-- =============================================
-- 1. Start XAMPP/WAMP
-- 2. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 3. Create a new database named 'fitness_pro_gym' OR
--    Run this SQL file directly
-- 4. The PHP code will auto-create tables if they don't exist
-- =============================================
