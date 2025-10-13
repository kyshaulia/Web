CREATE DATABASE db_hotel_kaltim;
USE db_hotel_kaltim;

CREATE TABLE hotels (
    id INT auto_increment KEY,
    nama_hotel VARCHAR(255) NOT NULL,
    lokasi VARCHAR(255) NOT NULL,
    bintang INT(1) NOT NULL,
    harga_per_malam DECIMAL(10,2) NOT NULL,
    deskripsi TEXT,
    fasilitas TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE  users (
    id INT auto_increment KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO hotels (nama_hotel, lokasi, bintang, harga_per_malam, deskripsi, fasilitas) VALUES
('Hotel Mesra Internasional', 'Jl. Pahlawan No. 1, Samarinda', 4, 326000, 'Hotel bintang 4 dengan fasilitas lengkap dan lokasi strategis di pusat kota Samarinda.', 'WiFi Gratis, Kolam Renang, Restaurant, Parkir Luas, AC'),
('Aston Samarinda', 'Jl. S. Parman No. 88, Samarinda', 5, 732000, 'Hotel bintang 5 mewah dengan convention center dan fasilitas bisnis lengkap.', 'Spa, Fitness Center, Business Center, Restoran, Bar, Kolam Renang'),
('Amaris Samarinda', 'Jl. Agus Salim No. 12, Samarinda', 4, 552000, 'Hotel modern dengan desain minimalis dan nyaman untuk perjalanan bisnis maupun liburan.', 'WiFi, Laundry, Cafe, Meeting Room, AC');

INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@hotelkaltim.id', 'admin'),
('user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user@example.com', 'user');