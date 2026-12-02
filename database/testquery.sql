CREATE DATABASE IF NOT EXISTS pokemon;
USE pokemon;

-- Create categories table first
CREATE TABLE IF NOT EXISTS categories (
   category_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
   category_name VARCHAR(50) NOT NULL
);

-- Insert categories
INSERT INTO categories (category_name)
VALUES(
   'Scarlet & Violet'),
   ('Mega Evolution');

-- Create products table
CREATE TABLE IF NOT EXISTS products (
   product_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
   category_id INT NOT NULL,
   product_name VARCHAR(50) NOT NULL,
   product_type VARCHAR(50) NOT NULL,
   quantity INT,
   price DECIMAL(10, 2),
   FOREIGN KEY (category_id)
     REFERENCES categories(category_id)
);

-- Insert a product
INSERT INTO products (category_id, product_name, product_type, quantity, price)
VALUES (1, 'Destined Rivals', 'Booster Pack', 50, 250.00);