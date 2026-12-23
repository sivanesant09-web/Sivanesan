CREATE DATABASE IF NOT EXISTS vet_token_system_db;
USE vet_token_system_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    qualification VARCHAR(100),
    availability ENUM('Available', 'On Leave') DEFAULT 'Available',
    timing VARCHAR(100),
    photo VARCHAR(255) DEFAULT 'default_doctor.png'
);

CREATE TABLE IF NOT EXISTS tokens (
    token_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    doctor_id INT,
    animal_type VARCHAR(50) NOT NULL,
    problem TEXT,
    token_number INT NOT NULL,
    visit_date DATE NOT NULL,
    visit_time TIME,
    status ENUM('Waiting', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Waiting',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id)
);

CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Default Admin (Password: admin123)
-- In a real scenario, this should be inserted via a script that hashes the password. 
-- For setup simplicity here, we'll assume we insert a hashed password later or handle it in the PHP login.
-- Let's insert a default admin with a placeholder hash or plain text for now if we are just testing, 
-- but better to do it right. I'll rely on the PHP register/login logic to handle hashes, 
-- or insert a hardcoded hash for 'admin123'. 
-- Hash for 'admin123' using PASSWORD_DEFAULT (bcrypt) is roughly:
-- $2y$10$Something...
-- I'll insert a known hash for 'admin123' (generated separately).
-- $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi is 'password', let's stick to generating it via PHP if needed, 
-- or just insert the admin on first run logic. 
-- For now, let's create the table only.
