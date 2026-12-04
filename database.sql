CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profile_image VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100) DEFAULT '',
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    state_of_origin VARCHAR(100) NOT NULL,
    local_government VARCHAR(100) NOT NULL,
    next_of_kin VARCHAR(150) NOT NULL,
    jamb_score INT NOT NULL,
    admission_status VARCHAR(20) NOT NULL DEFAULT 'Undecided',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
