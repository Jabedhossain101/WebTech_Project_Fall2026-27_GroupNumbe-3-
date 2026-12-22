-- Run this once in the SQL tab (or Import) of phpMyAdmin.
-- It is safe to run again: nothing is deleted or duplicated.

CREATE DATABASE IF NOT EXISTS doctor_panel;
USE doctor_panel;

-- Doctors (Register and Login)
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    department VARCHAR(50)  NOT NULL
);

-- Patients
CREATE TABLE IF NOT EXISTS patients (
    patient_id VARCHAR(10)  PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    age        INT          NOT NULL,
    gender     VARCHAR(10)  NOT NULL,
    phone      VARCHAR(20)  NOT NULL
);

-- Appointments (each one belongs to a patient)
CREATE TABLE IF NOT EXISTS appointments (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    patient_id       VARCHAR(10) NOT NULL,
    appointment_date DATE        NOT NULL,
    appointment_time VARCHAR(20) NOT NULL,
    reason           VARCHAR(100) NOT NULL,
    status           VARCHAR(20) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
);

-- Sample data
INSERT IGNORE INTO patients (patient_id, name, age, gender, phone) VALUES
    ('P101', 'Rafsan',     25, 'Male',   '01700000001'),
    ('P102', 'Fazly rahi', 31, 'Male',   '01700000002'),
    ('P103', 'shoheb',     28, 'Female', '01700000003');

INSERT IGNORE INTO appointments (id, patient_id, appointment_date, appointment_time, reason, status) VALUES
    (1, 'P101', '2026-11-15', '10:00 AM', 'Fever',           'Pending'),
    (2, 'P102', '2026-11-16', '11:30 AM', 'Headache',        'Confirmed'),
    (3, 'P103', '2026-11-17', '02:00 PM', 'Regular checkup', 'Pending');
