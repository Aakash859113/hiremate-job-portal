CREATE DATABASE IF NOT EXISTS hiremate_db;
USE hiremate_db;

CREATE TABLE IF NOT EXISTS admin_users (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS candidates (
    candidate_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(20),
    dob DATE,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    qualification VARCHAR(150),
    experience_years DECIMAL(4,1) DEFAULT 0,
    skills TEXT,
    resume VARCHAR(255),
    profile_photo VARCHAR(255),
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS employers (
    employer_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(150) NOT NULL,
    owner_name VARCHAR(150),
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    website VARCHAR(150),
    company_description TEXT,
    logo VARCHAR(255),
    verification_status VARCHAR(30) DEFAULT 'Pending',
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS job_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'Active'
);

CREATE TABLE IF NOT EXISTS jobs (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    category_id INT NOT NULL,
    job_title VARCHAR(150) NOT NULL,
    job_description TEXT,
    qualification VARCHAR(150),
    skills_required TEXT,
    experience_required VARCHAR(100),
    salary_min DECIMAL(10,2),
    salary_max DECIMAL(10,2),
    job_type VARCHAR(50),
    work_mode VARCHAR(50),
    location VARCHAR(150),
    vacancies INT DEFAULT 1,
    last_date DATE,
    job_status VARCHAR(30) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES employers(employer_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES job_categories(category_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    candidate_id INT NOT NULL,
    cover_letter TEXT,
    application_status VARCHAR(50) DEFAULT 'Applied',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_application (job_id, candidate_id),
    FOREIGN KEY (job_id) REFERENCES jobs(job_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS saved_jobs (
    saved_id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    candidate_id INT NOT NULL,
    saved_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_saved_job (job_id, candidate_id),
    FOREIGN KEY (job_id) REFERENCES jobs(job_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS interviews (
    interview_id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    employer_id INT NOT NULL,
    candidate_id INT NOT NULL,
    interview_date DATE,
    interview_time TIME,
    interview_mode VARCHAR(50),
    interview_link VARCHAR(255),
    interview_location VARCHAR(255),
    remarks TEXT,
    status VARCHAR(50) DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(application_id) ON DELETE CASCADE,
    FOREIGN KEY (employer_id) REFERENCES employers(employer_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_type VARCHAR(50),
    user_id INT,
    title VARCHAR(150),
    message TEXT,
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    user_type VARCHAR(50),
    user_id INT,
    subject VARCHAR(150),
    message TEXT,
    reply TEXT,
    status VARCHAR(30) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS website_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    website_name VARCHAR(150),
    tagline VARCHAR(255),
    email VARCHAR(150),
    phone VARCHAR(20),
    address TEXT,
    logo VARCHAR(255)
);

INSERT INTO admin_users (username, password, full_name) VALUES
('admin', '$2y$10$OTdlVgeNbmKxU5kVvdXFUOa1vSx6DUwkeacPQVsL0AlHpVsAZp0q2', 'System Administrator')
ON DUPLICATE KEY UPDATE username=username;
-- Default admin password: admin123

INSERT INTO job_categories (category_name) VALUES
('Information Technology'),('Accounting'),('Teaching'),('Sales & Marketing'),('Data Entry'),('Customer Support'),('Designing'),('Banking'),('Healthcare')
ON DUPLICATE KEY UPDATE category_name=category_name;

INSERT INTO website_settings (setting_id, website_name, tagline, email, phone, address) VALUES
(1, 'HireMate', 'Smart Hiring, Better Careers', 'info@hiremate.local', '+91 98765 43210', 'India')
ON DUPLICATE KEY UPDATE website_name=VALUES(website_name);
