-- Create database
CREATE DATABASE IF NOT EXISTS carsdekho_db;
USE carsdekho_db;

-- Table for storing form submissions
CREATE TABLE IF NOT EXISTS form_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    car_types TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for header content
CREATE TABLE IF NOT EXISTS header_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logo_url VARCHAR(255),
    menu_items TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for banners
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    image_url VARCHAR(255),
    link_url VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table for cars (most searched and latest)
CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(100),
    price VARCHAR(50),
    image_url VARCHAR(255),
    car_type VARCHAR(50),
    is_most_searched TINYINT(1) DEFAULT 0,
    is_latest TINYINT(1) DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default header content
INSERT INTO header_content (logo_url, menu_items) VALUES 
('assets/images/logo.png', '["Home", "New Cars", "Used Cars", "Compare", "News", "Reviews"]');

-- Insert sample banner
INSERT INTO banners (title, description, image_url, link_url, display_order) VALUES 
('Find Your Dream Car', 'Explore our wide range of cars', 'assets/images/banner1.jpg', '#', 1);

-- Insert sample cars
INSERT INTO cars (name, brand, price, image_url, car_type, is_most_searched, is_latest, display_order) VALUES
('Maruti Swift', 'Maruti', '₹5.73 Lakh', 'assets/images/swift.jpg', 'Hatchback', 1, 0, 1),
('Hyundai Creta', 'Hyundai', '₹10.99 Lakh', 'assets/images/creta.jpg', 'SUV', 1, 0, 2),
('Honda City', 'Honda', '₹11.99 Lakh', 'assets/images/city.jpg', 'Sedan', 1, 0, 3),
('Tata Nexon', 'Tata', '₹7.39 Lakh', 'assets/images/nexon.jpg', 'SUV', 0, 1, 1),
('Mahindra XUV700', 'Mahindra', '₹13.99 Lakh', 'assets/images/xuv700.jpg', 'SUV', 0, 1, 2),
('Toyota Innova', 'Toyota', '₹17.99 Lakh', 'assets/images/innova.jpg', 'SUV', 0, 1, 3);

