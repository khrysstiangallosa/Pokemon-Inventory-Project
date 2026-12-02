CREATE DATABASE IF NOT EXISTS pokemon;
USE pokemon;

-- Create categories table 
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    category_name VARCHAR(100) NOT NULL, -- Pokemon Era (eg. Scarlet & Violet)
    description TEXT
);

-- Create suppliers table
CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    supplier_name VARCHAR(100) NOT NULL,
    email VARCHAR(150)
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    category_id INT,
    supplier_id INT,
    product_type VARCHAR (50),
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);

-- Insert data into categories (Set Era)
INSERT INTO categories (category_name, DESCRIPTION) 

VALUES
('Mega Evolution', NULL),
('Scarlet & Violet', NULL),
('Sword & Shield', NULL);

-- Insert data into suppliers
INSERT INTO suppliers (supplier_name, email) 

VALUES
('CIITCG Distributors', 'orders@://example.com'),
('Khrysstian Wholesale TCG', 'sales@://example.com'),
('Fiona Co. Hobby Supplies', 'support@://example.com'),
('John Card Vault', 'contact@://example.com');

-- insert data into products table
INSERT INTO products
(product_name, category_id, supplier_id, product_type, quantity, price)
VALUES

-- MEGA EVOLUTION

('Mega Evolution Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Mega Evolution Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Mega Evolution Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Phantasmal Flames Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Phantasmal Flames Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Phantasmal Flames Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Ascended Heroes Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Ascended Heroes Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Ascended Heroes Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Perfect Order Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Perfect Order Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Perfect Order Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Chaos Rising Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Chaos Rising Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Chaos Rising Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Pitch Black Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Pitch Black Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Pitch Black Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

('Delta Reign Booster Box', 1, 1, 'Booster Box', 0, 161.64),
('Delta Reign Booster Bundle', 1, 1, 'Booster Bundle', 0, 26.94),
('Delta Reign Booster Pack', 1, 1, 'Booster Pack', 0, 4.49),

-- SCARLET & VIOLET

('Scarlet & Violet Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Scarlet & Violet Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Scarlet & Violet Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Paldea Evolved Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Paldea Evolved Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Paldea Evolved Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Obsidian Flames Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Obsidian Flames Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Obsidian Flames Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('151 Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('151 Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('151 Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Paradox Rift Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Paradox Rift Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Paradox Rift Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Paldean Fates Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Paldean Fates Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Paldean Fates Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Temporal Forces Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Temporal Forces Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Temporal Forces Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Twilight Masquerade Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Twilight Masquerade Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Twilight Masquerade Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Shrouded Fable Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Shrouded Fable Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Shrouded Fable Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Stellar Crown Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Stellar Crown Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Stellar Crown Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Surging Sparks Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Surging Sparks Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Surging Sparks Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Prismatic Evolutions Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Prismatic Evolutions Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Prismatic Evolutions Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Journey Together Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Journey Together Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Journey Together Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Destined Rivals Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Destined Rivals Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Destined Rivals Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('Black Bolt Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('Black Bolt Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('Black Bolt Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

('White Flare Booster Box', 2, 2, 'Booster Box', 0, 161.64),
('White Flare Booster Bundle', 2, 2, 'Booster Bundle', 0, 26.94),
('White Flare Booster Pack', 2, 2, 'Booster Pack', 0, 4.49),

-- SWORD & SHIELD

('Sword & Shield Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Sword & Shield Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Sword & Shield Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Rebel Clash Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Rebel Clash Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Rebel Clash Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Darkness Ablaze Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Darkness Ablaze Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Darkness Ablaze Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Vivid Voltage Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Vivid Voltage Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Vivid Voltage Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Battle Styles Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Battle Styles Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Battle Styles Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Chilling Reign Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Chilling Reign Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Chilling Reign Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Evolving Skies Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Evolving Skies Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Evolving Skies Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Fusion Strike Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Fusion Strike Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Fusion Strike Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Brilliant Stars Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Brilliant Stars Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Brilliant Stars Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Astral Radiance Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Astral Radiance Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Astral Radiance Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Lost Origin Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Lost Origin Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Lost Origin Booster Pack', 3, 3, 'Booster Pack', 0, 3.99),

('Silver Tempest Booster Box', 3, 3, 'Booster Box', 0, 143.64),
('Silver Tempest Booster Bundle', 3, 3, 'Booster Bundle', 0, 23.94),
('Silver Tempest Booster Pack', 3, 3, 'Booster Pack', 0, 3.99);