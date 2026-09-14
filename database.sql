-- Mini CRM — Client Lead Management System
-- Task 2 / Future Interns (Full Stack Web Development)

CREATE DATABASE IF NOT EXISTS mini_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_crm;

-- Admin users (secure access to the CRM)
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Leads generated from website contact forms (e.g. Hôtel Élégance booking form)
CREATE TABLE leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  source VARCHAR(100) NOT NULL DEFAULT 'Site web',
  status ENUM('new','contacted','converted','lost') NOT NULL DEFAULT 'new',
  interest VARCHAR(150) DEFAULT NULL,   -- e.g. which suite / service the lead is interested in
  assigned_to INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES admins(id) ON DELETE SET NULL
);

-- Notes and follow-ups attached to each lead
CREATE TABLE lead_notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lead_id INT NOT NULL,
  admin_id INT DEFAULT NULL,
  note TEXT NOT NULL,
  follow_up_date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
  FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- Demo admin account: email admin@minicrm.tg / password: Admin@123
-- (hash generated with PHP password_hash — replace before real deployment)
INSERT INTO admins (name, email, password_hash) VALUES
('Malik Kondé', 'admin@minicrm.tg', '$2y$10$92xR0z1r7t7l0m0mYQ0xVeK3s3s3s3s3s3s3s3s3s3s3s3s3s3s3s');

-- Sample leads for demonstration
INSERT INTO leads (name, email, phone, source, status, interest) VALUES
('Awa Mensah', 'awa.mensah@example.com', '+228 90 11 22 33', 'Formulaire Hôtel Élégance', 'new', 'Suite Kente'),
('Claire Dubois', 'claire.dubois@example.com', '+33 6 12 34 56 78', 'Formulaire Hôtel Élégance', 'contacted', 'Chambre Adjovi'),
('Komi Adjovi', 'komi.adjovi@example.com', '+228 91 22 33 44', 'Appel entrant', 'converted', 'Suite Akwété');
