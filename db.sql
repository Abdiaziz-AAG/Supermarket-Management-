-- db.sql
CREATE DATABASE IF NOT EXISTS pos_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pos_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','cashier') DEFAULT 'admin',
  name VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(100) UNIQUE,
  name VARCHAR(255),
  category VARCHAR(100),
  price DECIMAL(10,2),
  cost DECIMAL(10,2) DEFAULT 0,
  stock INT DEFAULT 0,
  threshold INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(50) UNIQUE,
  customer_id INT NULL,
  user_id INT,
  customer_name VARCHAR(255) NULL,
  subtotal DECIMAL(12,2),
  discount DECIMAL(12,2),
  tax DECIMAL(12,2),
  total DECIMAL(12,2),
  payment_method VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sale_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sale_id INT,
  product_id INT,
  qty INT,
  unit_price DECIMAL(10,2),
  total DECIMAL(12,2),
  FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  shop_name VARCHAR(200),
  shop_location VARCHAR(255),
  currency VARCHAR(10) DEFAULT 'USD',
  tax_percent DECIMAL(5,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- default admin user: admin / admin123
INSERT INTO users (username,password,role,name) VALUES 
('admin','$2y$10$w3d0iF6kU8t6aHWqJMX5ZuLxJqTn0k6r1UGzJb8Cz7n9QeFTm5h7i','admin','Administrator')
ON DUPLICATE KEY UPDATE username=username;

-- default settings
INSERT INTO settings (shop_name, shop_location, currency, tax_percent) VALUES
('Nasiye Shop','Zone-K Hodan, Mogadishu Somalia','USD',0);
