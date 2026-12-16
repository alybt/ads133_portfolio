-- =============================================================
-- ADS133 Portfolio — New/Hosted Database (schema + data)
-- Use this for hosted MySQL providers (TiDB Cloud, Aiven, etc.)
-- where the database is already created for you.
--
-- Import this file into your hosted database.
-- (Do NOT run DROP/CREATE DATABASE on managed hosts.)
--
-- Default sign-in account:
--   Email:    alelybitun.school@gmail.com
--   Password: admin123
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Clean existing tables/data (child tables first) so this can be re-run
DROP TABLE IF EXISTS project_description;
DROP TABLE IF EXISTS certificate_description;
DROP TABLE IF EXISTS work_experience;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS certificates;
DROP TABLE IF EXISTS educations;
DROP TABLE IF EXISTS descriptions;
DROP TABLE IF EXISTS links;
DROP TABLE IF EXISTS photos;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100),
    middle_name VARCHAR(100),
    last_name VARCHAR(100),
    email VARCHAR(250),
    password VARCHAR(250),
    phoneno VARCHAR(200),
    dob DATE,
    address VARCHAR(250),
    photo_path VARCHAR(250),

    CONSTRAINT user_name UNIQUE (first_name, middle_name, last_name),
    UNIQUE (email)
);

CREATE TABLE photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    path VARCHAR(250) NOT NULL
);

CREATE TABLE links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    link VARCHAR(250) NOT NULL
);

CREATE TABLE descriptions(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description LONGTEXT NOT NULL
);

CREATE TABLE educations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_name VARCHAR(250),
    address VARCHAR(250),
    grades DECIMAL(5,2),
    started_date DATE,
    end_date DATE,
    UNIQUE (school_name)
);

CREATE TABLE certificates(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(250),
    company VARCHAR(100),
    received_date DATE,
    UNIQUE(title)
);

CREATE TABLE certificate_description(
    certificate_id INT,
    description_id INT,
    FOREIGN KEY (certificate_id) REFERENCES certificates(id),
    FOREIGN KEY (description_id) REFERENCES descriptions(id)
) ;

CREATE TABLE projects(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    started_date DATE,
    end_date DATE,
    is_starred TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE project_description(
    project_id INT,
    description_id INT,
    path_id INT,
    link_id INT,
    FOREIGN KEY (project_id) REFERENCES projects(id),
    FOREIGN KEY (description_id) REFERENCES descriptions(id),
    FOREIGN KEY (path_id) REFERENCES photos(id),
    FOREIGN KEY (link_id) REFERENCES links(id)
);

CREATE TABLE work_experience(
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(100),
    started_date DATE,
    end_date DATE
);

-- =====================
-- Sample / portfolio data
-- =====================

-- 1. Users Table (Password: admin123)
INSERT INTO users (
    id, first_name, middle_name, last_name, email, password, phoneno, dob, address, photo_path
) VALUES (
    1,
    'Alely',
    'Pacifico',
    'Bitun',
    'alelybitun.school@gmail.com',
    '$2y$10$.aSFfu2yHZKSjXVtnZ1rpu2b9OxHL3P6ZK3n1R9kNjIxG3bWD3raO',
    '+639669382746',
    '2001-04-17',
    'Zamboanga City, Philippines',
    'assets/photos/avatar.png'
);

-- 2. Educations Table
INSERT INTO educations (id, school_name, address, grades, started_date, end_date) VALUES
(1, 'Western Mindanao State University - BS Information Technology', 'Normal Road, Baliwasan, Zamboanga City', 1.25, '2021-08-16', '2025-06-30'),
(2, 'Zamboanga City High School (Main) - Senior High School (STEM)', 'Tetuan, Zamboanga City', 94.50, '2019-06-03', '2021-05-28'),
(3, 'Regional Science High School for Region IX', 'Malagutay, Zamboanga City', 92.00, '2015-06-01', '2019-03-31');

-- 3. Standalone Social Links
INSERT INTO links (id, name, link) VALUES
(1, 'GitHub', 'https://github.com/alelybitun'),
(2, 'LinkedIn', 'https://linkedin.com/in/alelybitun'),
(3, 'Personal Website', 'https://alelybitun.dev'),
(4, 'Dev.to Tech Blog', 'https://dev.to/alelybitun'),
(5, 'Email Contact', 'mailto:alelybitun.school@gmail.com');

-- 4. Certificates & Descriptions
INSERT INTO certificates (id, title, company, received_date) VALUES
(1, 'Responsive Web Design Developer Certification', 'freeCodeCamp', '2024-03-15'),
(2, 'Backend Development and APIs', 'freeCodeCamp', '2024-05-22'),
(3, 'IT Specialist - Databases', 'Certiport', '2023-11-10'),
(4, 'CCNA: Introduction to Networks', 'Cisco Networking Academy', '2023-08-14');

INSERT INTO descriptions (id, title, description) VALUES
(1, 'Responsive Web Design', 'Comprehensive certification covering semantic HTML5, modern CSS3, Flexbox, CSS Grid, and accessible web layout practices.'),
(2, 'Backend Development and APIs', 'Hands-on training in Node.js, Express, MongoDB, Mongoose, and building secure RESTful APIs.'),
(3, 'IT Specialist - Databases', 'Validated skills in relational database design, SQL querying, normalization, and database administration.'),
(4, 'CCNA: Introduction to Networks & Switching', 'Network architectures, IP addressing (IPv4/IPv6), subnetting, ethernet protocols, and network media troubleshooting.');

INSERT INTO certificate_description (certificate_id, description_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4);

-- 5. Projects, Descriptions, Photos, and Project Links
INSERT INTO projects (id, title, started_date, end_date, is_starred) VALUES
(1, 'ADS133 Portfolio & RESTful API Platform', '2024-09-01', '2024-11-05', 1),
(2, 'CareFlow: Clinic Appointment & Patient Record System', '2024-01-15', '2024-05-20', 1),
(3, 'AssetTrack: Campus Equipment & Inventory Management', '2023-08-20', '2023-12-15', 1),
(4, 'MarkdownDocs: Collaborative Technical Documentation Hub', '2023-03-01', '2023-06-30', 1);

INSERT INTO descriptions (id, title, description) VALUES
(5, 'ADS133 Portfolio & RESTful API Platform', 'Full-stack portfolio and RESTful API management system built with native PHP 8 and MariaDB/MySQL. Features custom MVC routing, JWT-style session auth, real-time database health diagnostics, and interactive API documentation.'),
(6, 'CareFlow: Clinic Appointment & Patient Record System', 'Healthcare management portal streamlining patient appointments, doctor scheduling, electronic medical records (EMR), and SMS notifications. Built using PHP, MySQL, and Tailwind CSS.'),
(7, 'AssetTrack: Campus Equipment & Inventory Management', 'Web application designed for university laboratories to monitor hardware asset lifecycle, barcode check-in/check-out, maintenance requests, and audit reporting.'),
(8, 'MarkdownDocs: Collaborative Technical Documentation Hub', 'Lightweight developer documentation tool with instant live preview, syntax highlighting, full-text search, and automated table of contents generation.');

INSERT INTO photos (id, name, path) VALUES
(1, 'Portfolio Platform Screenshot', 'assets/photos/project1.svg'),
(2, 'CareFlow Dashboard View', 'assets/photos/project2.svg'),
(3, 'AssetTrack Inventory View', 'assets/photos/project3.svg'),
(4, 'MarkdownDocs Editor View', 'assets/photos/project4.svg');

INSERT INTO links (id, name, link) VALUES
(6, 'GitHub Repository', 'https://github.com/alelybitun/ads133_portfolio'),
(7, 'GitHub Repo', 'https://github.com/alelybitun/careflow-emr'),
(8, 'Live Demo', 'https://github.com/alelybitun/asset-tracker'),
(9, 'Demo & Code', 'https://github.com/alelybitun/markdowndocs');

INSERT INTO project_description (project_id, description_id, path_id, link_id) VALUES
(1, 5, 1, 6),
(2, 6, 2, 7),
(3, 7, 3, 8),
(4, 8, 4, 9);

SET FOREIGN_KEY_CHECKS = 1;
