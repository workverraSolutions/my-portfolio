<?php
/* =========================================
   WORKVERRA SOLUTIONS — DATABASE CONNECTION
   db.php
   ========================================= */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Change for production
define('DB_PASS', 'mysql');             // Change for production
define('DB_NAME', 'testdb');

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            error_log("DB Connection failed: " . $conn->connect_error);
            die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

/* =========================================
   RUN THIS SQL ONCE TO SET UP DATABASE:
   =========================================
   
   CREATE DATABASE IF NOT EXISTS testdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE testdb;

   -- Users table (admin authentication)
   CREATE TABLE IF NOT EXISTS users (
     id INT AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(100) NOT NULL,
     email VARCHAR(150) NOT NULL UNIQUE,
     password VARCHAR(255) NOT NULL,
     role ENUM('admin','user') DEFAULT 'user',
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Contact requests table
   CREATE TABLE IF NOT EXISTS contact_requests (
     id INT AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(100) NOT NULL,
     email VARCHAR(150) NOT NULL,
     phone VARCHAR(30),
     project_type VARCHAR(80),
     message TEXT NOT NULL,
     is_read TINYINT(1) DEFAULT 0,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Insert default admin (password: Admin@1234)
   INSERT IGNORE INTO users (name, email, password, role)
   VALUES ('Admin', 'admin@workverra.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
   
   ========================================= */
?>
