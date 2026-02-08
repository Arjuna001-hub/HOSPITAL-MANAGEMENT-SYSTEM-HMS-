-- =====================================
-- Hospital Management System Database
-- =====================================

CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

-- =====================================
-- USERS TABLE
-- =====================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    role VARCHAR(20) NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('admin','admin123','admin'),
('doctor1','doc123','doctor'),
('doctor2','doc123','doctor'),
('reception','rec123','staff');

-- =====================================
-- PATIENTS TABLE
-- =====================================
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(10),
    contact VARCHAR(20)
);

INSERT INTO patients (name, age, gender, contact) VALUES
('Ram Sharma', 35, 'Male', '9800000001'),
('Sita Thapa', 28, 'Female', '9800000002'),
('Hari KC', 40, 'Male', '9800000003'),
('Maya Gurung', 25, 'Female', '9800000004');

-- =====================================
-- DOCTORS TABLE
-- =====================================
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    contact VARCHAR(20),
    image VARCHAR(255)
);

INSERT INTO doctors (name, specialization, contact, image) VALUES
('Dr. Anil Singh','Cardiologist','9801111111','doctor1.jpg'),
('Dr. Rina Rai','Dermatologist','9801111112','doctor2.jpg'),
('Dr. Suman KC','Neurologist','9801111113','doctor3.jpg'),
('Dr. Pooja Thapa','Pediatrician','9801111114','doctor4.jpg');

-- =====================================
-- STAFF TABLE
-- =====================================
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    contact VARCHAR(20),
    image VARCHAR(255)
);

INSERT INTO staff (name, role, contact, image) VALUES
('Anjali sahani','Nurse','9822222221','staff1.jpg'),
('Josna tamang','Receptionist','9822222223','staff2.jpg'),
('Ram bhujel','Lab Technician','9822222224','staff3.jpg');

-- =====================================
-- REPORTS TABLE
-- =====================================

-- Create new reports table with PDF support
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    report_title VARCHAR(100) NOT NULL,
    pdf_file VARCHAR(255),   -- store PDF file name
    report_date DATE DEFAULT CURRENT_DATE
);

-- Insert sample data
INSERT INTO reports (patient_name, report_title, pdf_file, report_date) VALUES
('Ram Sharma','X-Ray Report','report1.pdf','2026-02-07'),
('Sita Thapa','Blood Test','report2.pdf','2026-02-07'),
('kamal KC','MRI Scan','report3.pdf','2026-02-07'),
('Maya Gurung','Ultrasound','report4.pdf','2026-02-07');

-- Create Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    remarks VARCHAR(255)
);

-- Insert sample data
INSERT INTO appointments (patient_name, doctor_name, appointment_date, appointment_time, remarks) VALUES
('Ram Sharma', 'Dr. Anil Singh', '2026-02-10', '10:30:00', 'Follow-up check'),
('Sita Thapa', 'Dr. Rina Rai', '2026-02-10', '11:00:00', 'Initial consultation'),
('Hari KC', 'Dr. Suman KC', '2026-02-11', '09:30:00', 'MRI review'),
('Maya Gurung', 'Dr. Pooja Thapa', '2026-02-11', '13:00:00', 'Pediatric check-up');
