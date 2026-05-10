CREATE DATABASE IF NOT EXISTS result_Bikram;
USE result_Bikram;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','student') DEFAULT 'student',
    roll_number VARCHAR(20),
    semester INT DEFAULT 3
);

CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    credit_hours INT DEFAULT 3,
    semester INT DEFAULT 3
);

CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    internal_marks FLOAT DEFAULT 0,
    external_marks FLOAT DEFAULT 0,
    total_marks FLOAT DEFAULT 0,
    grade VARCHAR(5),
    grade_point FLOAT DEFAULT 0,
    semester INT DEFAULT 3,
    academic_year VARCHAR(20) DEFAULT '2025/2026',
    UNIQUE KEY (student_id, subject_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    view_type ENUM('gpa','percentage') DEFAULT 'gpa'
);

CREATE TABLE IF NOT EXISTS xml_uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255),
    uploaded_by INT,
    records_imported INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'success',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin (password: admin123)
INSERT IGNORE INTO users (full_name, username, email, password, role)
VALUES ('Administrator', 'admin', 'admin@result.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Students (password: password)
INSERT IGNORE INTO users (full_name, username, email, password, role, roll_number, semester)
VALUES
('Bikram Thapa', 'bikram001', 'bikram@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'BCA-001', 3),
('Ram Sharma',   'ram002',    'ram@email.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'BCA-002', 3),
('Sita Poudel',  'sita003',   'sita@email.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'BCA-003', 3);

-- Subjects
INSERT IGNORE INTO subjects (subject_code, subject_name, credit_hours, semester) VALUES
('CS301', 'DSA',           3, 3),
('CS302', 'SAD',           3, 3),
('CS303', 'OOP in Java',   3, 3),
('MTH301','Mathematics',   3, 3),
('CS304', 'Web Technology',3, 3);

-- Sample results for Bikram (id=2)
INSERT IGNORE INTO results (student_id, subject_id, internal_marks, external_marks, total_marks, grade, grade_point, semester) VALUES
(2,1,32,55,87,'A', 3.7,3),
(2,2,28,48,76,'B+',3.3,3),
(2,3,35,58,93,'A+',4.0,3),
(2,4,25,42,67,'B', 3.0,3),
(2,5,38,62,100,'A+',4.0,3);

-- Sample results for Ram (id=3)
INSERT IGNORE INTO results (student_id, subject_id, internal_marks, external_marks, total_marks, grade, grade_point, semester) VALUES
(3,1,20,35,55,'C+',2.7,3),
(3,2,22,40,62,'B', 3.0,3),
(3,3,18,30,48,'C', 2.3,3),
(3,4,15,28,43,'C', 2.3,3),
(3,5,25,45,70,'B+',3.3,3);

-- Default preferences
INSERT IGNORE INTO user_preferences (user_id, view_type) VALUES (2,'gpa'),(3,'gpa');
