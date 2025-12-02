-- Database structure for Bengkel DNZ

CREATE DATABASE IF NOT EXISTS bengkel_dnz;
USE bengkel_dnz;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin (username: admin, password: admin123)
-- Note: Password should be hashed in production. For this simple example, we use MD5 or password_hash in PHP. 
-- Here inserting a raw placeholder (plaintext) so default credentials match README.
-- The auth script will upgrade this to a secure hashed value on first successful login.
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- Table: profile
CREATE TABLE IF NOT EXISTS profile (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    description TEXT,
    opening_hours VARCHAR(100)
);

INSERT INTO profile (id, name, address, phone, description, opening_hours) VALUES 
(1, 'Bengkel DNZ', 'Jl. Raya Utama No. 123, Jakarta', '0812-3456-7890', 'Bengkel terpercaya untuk perawatan dan perbaikan kendaraan Anda. Spesialis ban dan servis rutin.', 'Senin - Sabtu: 08.00 - 17.00');

-- Table: products (Ban, Spareparts, etc.)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: services (Layanan)
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    price_range VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: gallery
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);