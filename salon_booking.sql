-- Database: salon_booking
CREATE DATABASE IF NOT EXISTS salon_booking;
USE salon_booking;

-- Tabel Customers
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telepon VARCHAR(15) NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Layanan
CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    durasi INT NOT NULL COMMENT 'Durasi dalam menit',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Booking
CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    layanan_id INT NOT NULL,
    tanggal_booking DATE NOT NULL,
    waktu_booking TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (layanan_id) REFERENCES layanan(id) ON DELETE CASCADE
);

-- Data Sample Customers
INSERT INTO customers (nama, email, telepon, alamat) VALUES
('Siti Aminah', 'siti@email.com', '082345678901', 'Jl. Sudirman No. 25, Bandung'),

-- Data Sample Layanan
INSERT INTO layanan (nama_layanan, deskripsi, harga, durasi) VALUES
('Potong Rambut Wanita', 'Potong rambut stylish untuk wanita', 75000, 45),

-- Data Sample Booking
INSERT INTO booking (customer_id, layanan_id, tanggal_booking, waktu_booking, status, catatan) VALUES
(1, 1, '2025-10-20', '10:00:00', 'confirmed', 'Model pendek'),