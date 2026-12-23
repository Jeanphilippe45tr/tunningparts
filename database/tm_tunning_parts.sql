-- T&M Tunning Parts - Base schema (MySQL)
-- Import this file in phpMyAdmin or via MySQL CLI.

CREATE DATABASE IF NOT EXISTS tm_tunning_parts
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tm_tunning_parts;

-- Brands (Scania, Volvo, etc.)
CREATE TABLE IF NOT EXISTS brands (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  logo_path VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Product categories
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  description TEXT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products / spare parts
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  brand_id INT UNSIGNED NULL,
  name VARCHAR(180) NOT NULL,
  reference VARCHAR(120) DEFAULT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) DEFAULT NULL, -- NULL = price on request
  currency CHAR(3) NOT NULL DEFAULT 'EUR',
  image_path VARCHAR(255) DEFAULT NULL,
  stock_status ENUM('in_stock', 'on_order', 'out_of_stock') NOT NULL DEFAULT 'in_stock',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_products_brand FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL,
  INDEX idx_products_brand (brand_id),
  INDEX idx_products_category (category_id),
  INDEX idx_products_active (is_active)
) ENGINE=InnoDB;

-- WhatsApp inquiries / order requests (optional tracking)
CREATE TABLE IF NOT EXISTS inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  truck_brand VARCHAR(100) DEFAULT NULL,
  truck_model VARCHAR(120) DEFAULT NULL,
  part_requested VARCHAR(180) NOT NULL,
  details TEXT NULL,
  source VARCHAR(40) NOT NULL DEFAULT 'website',
  status ENUM('new', 'contacted', 'quoted', 'closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed brands
INSERT INTO brands (name, slug) VALUES
  ('Scania', 'scania'),
  ('Volvo', 'volvo'),
  ('Mercedes-Benz', 'mercedes-benz'),
  ('MAN', 'man'),
  ('DAF', 'daf'),
  ('Renault Trucks', 'renault-trucks'),
  ('Iveco', 'iveco')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Seed categories
INSERT INTO categories (name, slug, description) VALUES
  ('Carrosserie & Éclairage', 'carrosserie-eclairage', 'Pare-chocs, calandres, phares, déflecteurs et accessoires extérieurs.'),
  ('Moteur & Mécanique', 'moteur-mecanique', 'Filtres, courroies, embrayage, pièces moteur et composants fiables.'),
  ('Freinage & Suspension', 'freinage-suspension', 'Disques, plaquettes, coussins d''air et suspension.'),
  ('Intérieur & Confort', 'interieur-confort', 'Sièges, tapis, accessoires cabine et équipements.')
ON DUPLICATE KEY UPDATE name = VALUES(name);
