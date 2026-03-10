-- HEALING COMPASS DATABASE SCHEMA

CREATE DATABASE IF NOT EXISTS healing_compass;
USE healing_compass;

-- Users table (Admin, Healer, User)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'healer', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Healers table (Extension of users for healer-specific info)
CREATE TABLE healers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(255),
    location_name VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    contact_info VARCHAR(255),
    description TEXT,
    profile_picture VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Plants table
CREATE TABLE plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(100),
    description TEXT,
    illness_treated TEXT,
    preparation_method TEXT,
    plant_image VARCHAR(255),
    source_reference VARCHAR(255),
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    healer_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (healer_id) REFERENCES healers(id)
);

-- AI Logs (Chatbot & Recognition history)
CREATE TABLE ai_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action_type ENUM('chatbot', 'recognition'),
    query TEXT,
    response TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Plant Identification history
CREATE TABLE plant_identifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    image_path VARCHAR(255),
    identified_name VARCHAR(100),
    confidence DECIMAL(5, 2),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Sample Data
INSERT INTO plants (plant_name, scientific_name, description, illness_treated, preparation_method) VALUES 
('Aloe Vera', 'Aloe barbadensis miller', 'Succulent plant species of the genus Aloe.', 'Sunburn, skin irritation, constipation', 'Apply gel directly to skin or mix with juice for ingestion.'),
('Neem', 'Azadirachta indica', 'A tree in the mahogany family Meliaceae.', 'Skin diseases, fever, dental health', 'Crushed leaves used as a paste or boiled for a wash.');
