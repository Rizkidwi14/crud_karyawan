
DROP DATABASE IF EXISTS karyawan_db;

CREATE DATABASE karyawan_db
CHARACTER SET utf8
COLLATE utf8_unicode_ci;

USE karyawan_db;

CREATE TABLE departments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_department_name (department_name)
) ENGINE=InnoDB;

CREATE TABLE employees (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    employee_number VARCHAR(20) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    department_id INT UNSIGNED NOT NULL,
    position VARCHAR(100) NOT NULL,
    hire_date DATE NOT NULL,
    status ENUM('Aktif','Tidak Aktif','Cuti') NOT NULL DEFAULT 'Aktif',
    PRIMARY KEY (id),
    UNIQUE KEY uq_employee_number (employee_number),
    UNIQUE KEY uq_email (email),
    CONSTRAINT fk_employee_department
        FOREIGN KEY (department_id)
        REFERENCES departments(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE leave_requests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    employee_id INT UNSIGNED NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason VARCHAR(255) NOT NULL,
    status ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    created_at DATE NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_leave_employee
        FOREIGN KEY (employee_id)
        REFERENCES employees(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO departments (department_name, description) VALUES
('IT', 'Teknologi informasi'),
('HRD', 'Sumber daya manusia'),
('Keuangan', 'Keuangan dan akuntansi'),
('Marketing', 'Pemasaran'),
('Operasional', 'Operasional perusahaan');

INSERT INTO employees
(employee_number, full_name, email, phone, department_id, position, hire_date, status)
VALUES
('0000001', 'Andi Pratama', 'andi.pratama@gmail.com', '081234567801', 1, 'Web Developer', '2022-01-10', 'Aktif'),
('0000002', 'Budi Santoso', 'budi.santoso@gmail.com', '081234567802', 2, 'Staff HRD', '2021-06-15', 'Aktif'),
('0000003', 'Citra Lestari', 'citra.lestari@gmail.com', '081234567803', 3, 'Accountant', '2023-03-01', 'Aktif'),
('0000004', 'Dewi Anggraini', 'dewi.anggraini@gmail.com', '081234567804', 4, 'Marketing Officer', '2020-11-20', 'Cuti'),
('0000005', 'Eko Wijaya', 'eko.wijaya@gmail.com', '081234567805', 5, 'Supervisor', '2019-08-05', 'Tidak Aktif');

INSERT INTO leave_requests
(employee_id, start_date, end_date, reason, status, created_at)
VALUES
(1, '2026-01-10', '2026-01-12', 'Liburan keluarga', 'Disetujui', '2025-12-20'),
(2, '2026-02-03', '2026-02-04', 'Keperluan pribadi', 'Menunggu', '2026-01-25'),
(4, '2026-03-15', '2026-03-20', 'Cuti tahunan', 'Disetujui', '2026-02-28'),
(3, '2026-04-01', '2026-04-01', 'Keperluan keluarga', 'Ditolak', '2026-03-20'),
(5, '2026-05-10', '2026-05-11', 'Perawatan kesehatan', 'Menunggu', '2026-04-30');
