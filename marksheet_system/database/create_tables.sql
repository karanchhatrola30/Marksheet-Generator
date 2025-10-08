CREATE DATABASE IF NOT EXISTS marksheet_system;
USE marksheet_system;

-- Students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gr_number VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    standard VARCHAR(10) NOT NULL,
    department ENUM('Commerce', 'Science', 'Arts', 'Other') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subjects table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    exam_max_marks INT DEFAULT 80,
    oral_max_marks INT DEFAULT 20,
    total_max_marks INT DEFAULT 100
);

-- Marks table
CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_obtained INT DEFAULT 0,
    oral_obtained INT DEFAULT 0,
    total_obtained INT DEFAULT 0,
    percentage DECIMAL(5,2) DEFAULT 0,
    grade VARCHAR(2) DEFAULT 'F',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY (student_id, subject_id)
);

-- School settings table
CREATE TABLE school_settings (
    id INT PRIMARY KEY DEFAULT 1,
    school_name VARCHAR(200) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100)
);

-- Insert default school settings
INSERT INTO school_settings (id, school_name) VALUES (1, 'Gajanan School Ahmedabad');

-- Insert default subjects
INSERT INTO subjects (name, exam_max_marks, oral_max_marks, total_max_marks) VALUES
('English', 80, 20, 100),
('Mathematics', 80, 20, 100),
('Physics', 80, 20, 100),
('Chemistry', 80, 20, 100),
('Biology', 80, 20, 100),
('Computer Science', 80, 20, 100),
('History', 80, 20, 100),
('Geography', 80, 20, 100),
('Economics', 80, 20, 100),
('Accountancy', 80, 20, 100);