-- =========================================
-- WORKVERRA SOLUTIONS — DATABASE SETUP
-- Run this in phpMyAdmin or MySQL CLI
-- =========================================

-- Step 1: Create database
CREATE DATABASE IF NOT EXISTS testdb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE testdb;

-- Step 2: Users table (admin + future user accounts)
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100)  NOT NULL,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  password   VARCHAR(255)  NOT NULL,
  role       ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Step 3: Contact requests table
CREATE TABLE IF NOT EXISTS contact_requests (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL,
  phone        VARCHAR(30),
  project_type VARCHAR(80),
  message      TEXT NOT NULL,
  is_read      TINYINT(1) NOT NULL DEFAULT 0,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Step 4: Insert default admin user
-- Default credentials: admin@workverra.com / Admin@1234
-- Password hash is bcrypt of 'Admin@1234'
INSERT IGNORE INTO users (name, email, password, role)
VALUES (
  'Admin',
  'admin@workverra.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin'
);

-- =========================================
-- NOTE: The default password hash above is
-- for the string 'password' (Laravel default).
-- To set your own password, run this PHP:
--
--   echo password_hash('YourNewPassword', PASSWORD_DEFAULT);
--
-- Then UPDATE users SET password = '<hash>'
-- WHERE email = 'admin@workverra.com';
-- =========================================

-- Optional: Insert sample contact data for testing
INSERT INTO contact_requests (name, email, phone, project_type, message) VALUES
('John Smith',    'john@example.com',  '+1-555-0100', 'Web Development',  'I need a custom e-commerce website for my clothing brand.'),
('Priya Sharma',  'priya@example.com', '+91-9876543', 'Graphic Design',   'Looking for a complete brand identity package including logo.'),
('Carlos Rivera', 'carlos@example.com','',            'SEO & Marketing',  'My website traffic has dropped 50%. Need SEO audit.'),
('Emma Williams', 'emma@example.com',  '+44-7911234', 'App Development',  'Mobile app for food delivery startup. iOS and Android.');
