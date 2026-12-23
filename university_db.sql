-- ============================================================
-- Name: Demilade Akinyooye
-- Student ID: 24071522
-- Assignment: Homework 4 - University Course Registration System
-- Date: 2026-12-24
-- ============================================================

-- Drop the database so this script can be executed repeatedly.
DROP DATABASE IF EXISTS university_db;

-- Create and select the database for the remaining statements.
CREATE DATABASE university_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Drop tables explicitly when re-running after USE changes.
-- The child table is dropped before tables referenced by it.
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- Academic departments available at the university.
CREATE TABLE departments (
    department_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL,
    department_code VARCHAR(10) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (department_id),
    UNIQUE KEY uq_department_name (department_name),
    UNIQUE KEY uq_department_code (department_code)
) ENGINE=InnoDB;

-- Academic terms in which courses can be offered.
CREATE TABLE semesters (
    semester_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    semester_name VARCHAR(50) NOT NULL,
    academic_year VARCHAR(9) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('Upcoming', 'Active', 'Completed') NOT NULL DEFAULT 'Upcoming',
    PRIMARY KEY (semester_id),
    UNIQUE KEY uq_semester_name (semester_name),
    CONSTRAINT chk_semester_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- Faculty members belong to exactly one department.
CREATE TABLE instructors (
    instructor_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    department_id INT UNSIGNED NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    hire_date DATE NULL,
    PRIMARY KEY (instructor_id),
    UNIQUE KEY uq_instructor_email (email),
    CONSTRAINT fk_instructor_department
        FOREIGN KEY (department_id)
        REFERENCES departments (department_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_instructor_hire_date CHECK (hire_date IS NULL OR hire_date >= '1950-01-01')
) ENGINE=InnoDB;

-- Students have a major linked to an academic department.
CREATE TABLE students (
    student_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    department_id INT UNSIGNED NOT NULL,
    student_code VARCHAR(20) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE NOT NULL,
    enrollment_date DATE NOT NULL,
    status ENUM('Active', 'Graduated', 'Suspended', 'Withdrawn') NOT NULL DEFAULT 'Active',
    PRIMARY KEY (student_id),
    UNIQUE KEY uq_student_code (student_code),
    UNIQUE KEY uq_student_email (email),
    CONSTRAINT fk_student_department
        FOREIGN KEY (department_id)
        REFERENCES departments (department_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_student_birth_date CHECK (date_of_birth < enrollment_date)
) ENGINE=InnoDB;

-- Each course belongs to a department and is assigned to an instructor.
CREATE TABLE courses (
    course_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    department_id INT UNSIGNED NOT NULL,
    instructor_id INT UNSIGNED NOT NULL,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    credits TINYINT UNSIGNED NOT NULL DEFAULT 3,
    max_students SMALLINT UNSIGNED NOT NULL DEFAULT 40,
    PRIMARY KEY (course_id),
    UNIQUE KEY uq_course_code (course_code),
    CONSTRAINT fk_course_department
        FOREIGN KEY (department_id)
        REFERENCES departments (department_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_course_instructor
        FOREIGN KEY (instructor_id)
        REFERENCES instructors (instructor_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 6),
    CONSTRAINT chk_course_capacity CHECK (max_students BETWEEN 1 AND 500)
) ENGINE=InnoDB;

-- Junction table: a student registers for a course in one semester.
-- The unique constraint prevents the same student-course-semester combination twice.
CREATE TABLE enrollments (
    enrollment_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    semester_id INT UNSIGNED NOT NULL,
    enrollment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    grade DECIMAL(4,2) NULL,
    letter_grade ENUM('A', 'B', 'C', 'D', 'F') NULL,
    status ENUM('Registered', 'Completed', 'Dropped', 'Failed') NOT NULL DEFAULT 'Registered',
    PRIMARY KEY (enrollment_id),
    UNIQUE KEY uq_student_course_semester (student_id, course_id, semester_id),
    CONSTRAINT fk_enrollment_student
        FOREIGN KEY (student_id)
        REFERENCES students (student_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_enrollment_course
        FOREIGN KEY (course_id)
        REFERENCES courses (course_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_enrollment_semester
        FOREIGN KEY (semester_id)
        REFERENCES semesters (semester_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_enrollment_grade CHECK (grade IS NULL OR grade BETWEEN 0.00 AND 4.00)
) ENGINE=InnoDB;

-- 5 academic departments.
INSERT INTO departments (department_name, department_code, description) VALUES
('Computer Science', 'CS', 'Software, algorithms, databases, and computing systems.'),
('Information Technology', 'IT', 'Computer networks, system administration, and enterprise IT.'),
('Business Administration', 'BA', 'Management, finance, marketing, and entrepreneurship.'),
('Electrical Engineering', 'EE', 'Circuits, electronics, embedded systems, and power engineering.'),
('Economics', 'ECON', 'Microeconomics, macroeconomics, statistics, and public policy.');

-- 5 academic semesters spanning past and upcoming terms.
INSERT INTO semesters (semester_name, academic_year, start_date, end_date, status) VALUES
('Fall 2024', '2024-2025', '2024-09-02', '2025-01-10', 'Completed'),
('Spring 2025', '2024-2025', '2025-02-10', '2025-06-20', 'Completed'),
('Fall 2025', '2025-2026', '2025-09-01', '2026-01-09', 'Completed'),
('Spring 2026', '2025-2026', '2026-02-09', '2026-06-19', 'Active'),
('Fall 2026', '2026-2027', '2026-09-07', '2027-01-15', 'Upcoming');

-- 5 Vietnamese instructors, each assigned to a department.
INSERT INTO instructors (department_id, first_name, last_name, email, phone, hire_date) VALUES
(1, 'Minh', 'Nguyen', 'minh.nguyen@vnu.edu.vn', '0901234567', '2018-09-01'),
(1, 'Lan', 'Tran', 'lan.tran@vnu.edu.vn', '0912345678', '2020-02-15'),
(2, 'Hoang', 'Pham', 'hoang.pham@vnu.edu.vn', '0923456789', '2016-08-20'),
(3, 'Mai', 'Le', 'mai.le@vnu.edu.vn', '0934567890', '2019-10-01'),
(4, 'Duc', 'Hoang', 'duc.hoang@vnu.edu.vn', '0945678901', '2017-01-15');

-- 5 students with realistic student codes and major departments.
INSERT INTO students (department_id, student_code, first_name, last_name, email, gender, date_of_birth, enrollment_date, status) VALUES
(1, '24071522', 'Demilade', 'Akinyooye', 'demilade.akinyooye@student.vnu.edu.vn', 'Female', '2005-04-12', '2024-09-02', 'Active'),
(1, '24071523', 'Nguyen Minh', 'Anh', 'nguyenminhanh@student.vnu.edu.vn', 'Female', '2006-01-18', '2024-09-02', 'Active'),
(2, '24071524', 'Tran Quoc', 'Bao', 'tranquocbao@student.vnu.edu.vn', 'Male', '2005-11-03', '2024-09-02', 'Active'),
(3, '24071525', 'Le Thu', 'Huong', 'lethuhuong@student.vnu.edu.vn', 'Female', '2005-07-25', '2024-09-02', 'Active'),
(4, '24071526', 'Pham Van', 'Kien', 'phamvankien@student.vnu.edu.vn', 'Male', '2004-12-09', '2024-09-02', 'Active');

-- 5 course offerings linked to departments and instructors.
INSERT INTO courses (department_id, instructor_id, course_code, course_name, description, credits, max_students) VALUES
(1, 1, 'CS101', 'Introduction to Programming', 'Problem solving and programming fundamentals using Python.', 3, 40),
(1, 2, 'CS202', 'Database Systems', 'Relational database design, SQL, transactions, and normalization.', 4, 35),
(2, 3, 'IT215', 'Computer Networks', 'Network architecture, protocols, addressing, and security basics.', 3, 45),
(3, 4, 'BA301', 'Principles of Management', 'Planning, organizing, leading, and controlling organizations.', 3, 50),
(4, 5, 'EE220', 'Digital Electronics', 'Logic gates, combinational circuits, sequential circuits, and hardware design.', 4, 30);

-- 12 sample enrollments across the five courses and several semesters.
INSERT INTO enrollments (student_id, course_id, semester_id, grade, letter_grade, status) VALUES
(1, 1, 1, 3.70, 'A', 'Completed'),
(1, 2, 2, 3.30, 'B', 'Completed'),
(1, 3, 3, NULL, NULL, 'Registered'),
(2, 1, 1, 3.50, 'A', 'Completed'),
(2, 2, 3, 3.20, 'B', 'Completed'),
(2, 5, 4, NULL, NULL, 'Registered'),
(3, 3, 2, 3.40, 'B', 'Completed'),
(3, 2, 4, NULL, NULL, 'Registered'),
(4, 4, 1, 3.60, 'A', 'Completed'),
(4, 2, 3, 2.70, 'C', 'Completed'),
(5, 5, 2, 3.80, 'A', 'Completed'),
(5, 3, 4, NULL, NULL, 'Registered');
