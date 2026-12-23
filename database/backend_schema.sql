-- T&M Tunning Parts - Backend/Admin schema (MySQL/MariaDB)
-- Import this file in phpMyAdmin after creating/selecting the database.

CREATE DATABASE IF NOT EXISTS tm_tunning_parts
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tm_tunning_parts;

-- --------------------------------------------------------
-- Admin users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin (username: juiceworld / password: 2026tunning!)
INSERT INTO admin_users (username, password_hash)
VALUES ('juiceworld', '$2y$10$zKbhQJYGa9txzs6nbuc3LOZPtwB1qClzfErwif.BgCQ3tC02cDveS')
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- --------------------------------------------------------
-- Site settings (WhatsApp number, site info, etc.)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS site_settings (
  setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
  setting_value TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO site_settings (setting_key, setting_value) VALUES
  ('site_name', 'T&M Tunning Parts'),
  ('site_tagline', 'Pièces détachées poids lourds - Europe'),
  ('whatsapp_number', '33768235333'),
  ('whatsapp_number_display', '+33 7 68 23 53 33'),
  ('contact_email', ''),
  ('contact_phone', '+33 7 68 23 53 33'),
  ('shipping_zone', 'Toute l''Europe')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- --------------------------------------------------------
-- Brands
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS brands (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  logo_path VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Categories
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  description TEXT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Products
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  brand_id INT UNSIGNED NULL,
  brand_name VARCHAR(120) NULL,
  name VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NULL,
  reference VARCHAR(120) DEFAULT NULL,
  description TEXT NULL,
  short_description VARCHAR(255) NULL,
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
  INDEX idx_products_active (is_active),
  INDEX idx_products_slug (slug)
) ENGINE=InnoDB;

-- For existing installations (MariaDB supports IF NOT EXISTS on ADD COLUMN)
ALTER TABLE products ADD COLUMN IF NOT EXISTS slug VARCHAR(200) NULL AFTER name;
ALTER TABLE products ADD COLUMN IF NOT EXISTS brand_name VARCHAR(120) NULL AFTER brand_id;
ALTER TABLE products ADD COLUMN IF NOT EXISTS short_description VARCHAR(255) NULL AFTER description;
ALTER TABLE categories ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) DEFAULT NULL AFTER description;
ALTER TABLE categories ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER image_path;

-- --------------------------------------------------------
-- Product images (multiple images per product)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS product_images (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX idx_product_images_product (product_id)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Orders / quote requests received from website
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(40) NOT NULL UNIQUE,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  email VARCHAR(150) DEFAULT NULL,
  truck_brand VARCHAR(100) DEFAULT NULL,
  truck_model VARCHAR(120) DEFAULT NULL,
  part_name VARCHAR(180) NOT NULL,
  part_reference VARCHAR(120) DEFAULT NULL,
  quantity VARCHAR(40) DEFAULT NULL,
  country VARCHAR(100) DEFAULT NULL,
  message TEXT NULL,
  source_page VARCHAR(60) DEFAULT 'website',
  status ENUM('new','contacted','quoted','processing','shipped','closed','cancelled') NOT NULL DEFAULT 'new',
  admin_note TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_orders_status (status),
  INDEX idx_orders_created (created_at)
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Seed brands
-- --------------------------------------------------------
INSERT INTO brands (name, slug) VALUES
  ('Scania', 'scania'),
  ('Volvo', 'volvo'),
  ('Mercedes-Benz', 'mercedes-benz'),
  ('MAN', 'man'),
  ('DAF', 'daf'),
  ('Renault Trucks', 'renault-trucks'),
  ('Iveco', 'iveco')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- --------------------------------------------------------
-- Seed categories
-- --------------------------------------------------------
INSERT INTO categories (name, slug, description) VALUES
  ('Carrosserie & Éclairage', 'carrosserie-eclairage', 'Pare-chocs, calandres, phares, déflecteurs et accessoires extérieurs.'),
  ('Moteur & Mécanique', 'moteur-mecanique', 'Filtres, courroies, embrayage, pièces moteur et composants fiables.'),
  ('Freinage & Suspension', 'freinage-suspension', 'Disques, plaquettes, coussins d''air et suspension.'),
  ('Intérieur & Confort', 'interieur-confort', 'Sièges, tapis, accessoires cabine et équipements.')
ON DUPLICATE KEY UPDATE name = VALUES(name);
