-- Create the database
CREATE DATABASE IF NOT EXISTS auction_db;
USE auction_db;

-- Create the admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a sample admin
INSERT INTO admins (email, password) VALUES ('adminhere@gmail.com', 'admin123');

-- Create the users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert a sample user
INSERT INTO users (name, email, password, phone, address, is_active)
VALUES (
    'kewal',
    'kewal@gmail.com',
    'user123',  -- Example hashed password
    '9817345178',
    'kathmandu',
    TRUE
);

-- Create the categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES 
('Electronics', 'All kinds of electronic items'),
('Books', 'Books from various genres');

-- Create the subcategories table
CREATE TABLE IF NOT EXISTS subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert sample subcategories
INSERT INTO subcategories (category_id, name, description) VALUES 
(1, 'Mobile Phones', 'Latest mobile phones'),
(1, 'Laptops', 'Various brands of laptops'),
(2, 'Fiction', 'Fictional books'),
(2, 'Non-Fiction', 'Non-fictional books');

-- Create the products table
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category_id INT,
    subcategory_id INT,
    image VARCHAR(255) NOT NULL,  -- Column to store image URL or path, mandatory
    starting_price DECIMAL(10, 2) NOT NULL,  -- The initial price when auction starts
    current_price DECIMAL(10, 2) NOT NULL,  -- The current price of the product
    status ENUM('pending', 'rejected', 'approved') DEFAULT 'pending',  -- Status field
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT,
    bidding_duration INT,  -- Added column (in seconds)
    bidding_start_time DATETIME DEFAULT NULL,
    creation_date DATE DEFAULT NULL,
    place_of_origin VARCHAR(255) DEFAULT NULL,
    artist_name VARCHAR(255) DEFAULT NULL,
    product_condition VARCHAR(255) DEFAULT NULL,
    consent BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Create the bids table
CREATE TABLE IF NOT EXISTS bids (
    bid_id INT AUTO_INCREMENT PRIMARY KEY,       -- Unique identifier for each bid
    product_id INT NOT NULL,                    -- ID of the product being bid on
    bid_amount DECIMAL(10, 2) NOT NULL,         -- The amount of the bid
    bid_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Time when the bid was placed
    user_id INT NOT NULL,                       -- ID of the user placing the bid
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE, -- Foreign key linking to products
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE -- Foreign key linking to users
);
