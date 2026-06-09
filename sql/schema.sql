-- Ultraman Cinema Merch & Ticket Store
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS ultraman_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ultraman_store;

-- Users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    address VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(200) NOT NULL,
    eras ENUM('GCS', 'TGV', 'Dadi Cinema') NOT NULL,
    movie VARCHAR(200) NOT NULL,
    brand VARCHAR(100) DEFAULT NULL,
    category ENUM('Top', 'Bottom', 'Accessories', 'Ticket') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'image/productImage/placeholder.svg',
    description TEXT,
    washing_instruction TEXT,
    size_guide TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Product sizes (stock per size)
CREATE TABLE product_size (
    size_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    size VARCHAR(50) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    preview VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Orders
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    purchase_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Shipped', 'Completed') NOT NULL DEFAULT 'Pending',
    contact_phone VARCHAR(20) NOT NULL,
    delivery_address VARCHAR(255) DEFAULT NULL,
    payment_method ENUM('Online Banking', 'Touch n Go') DEFAULT 'Online Banking',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Order items
CREATE TABLE order_product (
    order_product_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    size_id INT DEFAULT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (size_id) REFERENCES product_size(size_id)
);

-- Reviews
CREATE TABLE reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    order_id INT DEFAULT NULL,
    rating ENUM('bad', 'medium', 'good') NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE SET NULL
);

-- Default admin (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample products: 8 per era (GCS, TGV, Dadi Cinema)
INSERT INTO products (product_name, eras, movie, brand, category, price, image, description, washing_instruction, size_guide) VALUES
-- GCS Products
('Ultraman GCS Classic Tee', 'GCS', 'Ultraman Rising', 'Double 7', 'Top', 49.90, 'image/productImage/photo_1_2026-06-03_14-25-41.jpg', 'Premium cotton tee featuring classic Ultraman design from GCS cinema collection.', 'Machine wash cold. Do not bleach. Tumble dry low.', 'S: chest 96cm | M: chest 101cm | L: chest 106cm | XL: chest 111cm'),
('Ultraman GCS Hoodie', 'GCS', 'Ultraman Rising', 'Double 7', 'Top', 89.90, 'image/productImage/placeholder.svg', 'Cozy hoodie with embroidered Ultraman logo.', 'Machine wash cold inside out. Do not iron on print.', 'S-XL available. Relaxed fit.'),
('Ultraman GCS Jacket', 'GCS', 'Shin Ultraman', 'Double 7', 'Top', 129.90, 'image/productImage/placeholder.svg', 'Lightweight windbreaker jacket with reflective Ultraman emblem.', 'Wipe clean or gentle machine wash.', 'True to size. Model wears M.'),
('GCS Movie Ticket - Standard', 'GCS', 'Ultraman Rising', 'GCS', 'Bottom', 15.00, 'image/productImage/placeholder.svg', 'Standard seat movie ticket for GCS cinemas.', 'N/A - Digital ticket', 'One size'),
('GCS Movie Ticket - Premium', 'GCS', 'Shin Ultraman', 'GCS', 'Bottom', 25.00, 'image/productImage/placeholder.svg', 'Premium recliner seat ticket for GCS cinemas.', 'N/A - Digital ticket', 'One size'),
('Ultraman GCS Keychain', 'GCS', 'Ultraman Rising', 'Rf Double 7', 'Accessories', 19.90, 'image/productImage/placeholder.svg', 'Metal keychain with Ultraman GCS edition charm.', 'Wipe with dry cloth.', 'One size'),
('Ultraman GCS Socks', 'GCS', 'Ultraman Rising', 'Tntco', 'Accessories', 24.90, 'image/productImage/placeholder.svg', 'Crew socks with Ultraman pattern.', 'Machine wash cold.', 'Free size fits EU 39-44'),
('Ultraman GCS Pendant', 'GCS', 'Shin Ultraman', 'Double 7', 'Accessories', 59.90, 'image/productImage/placeholder.svg', 'Stainless steel Ultraman pendant necklace.', 'Avoid water contact. Polish with soft cloth.', 'Chain length 50cm'),

-- TGV Products
('Ultraman TGV Classic Tee', 'TGV', 'Ultraman Blazar', 'Double 7', 'Top', 49.90, 'image/productImage/placeholder.svg', 'TGV exclusive Ultraman Blazar graphic tee.', 'Machine wash cold. Do not bleach.', 'S-XL available'),
('Ultraman TGV Hoodie', 'TGV', 'Ultraman Blazar', 'Double 7', 'Top', 89.90, 'image/productImage/placeholder.svg', 'Limited edition TGV x Ultraman hoodie.', 'Machine wash cold inside out.', 'Relaxed fit'),
('Ultraman TGV Jacket', 'TGV', 'Ultraman Arc', 'Double 7', 'Top', 129.90, 'image/productImage/placeholder.svg', 'TGV cinema exclusive outwear jacket.', 'Gentle machine wash.', 'True to size'),
('TGV Movie Ticket - Standard', 'TGV', 'Ultraman Blazar', 'TGV', 'Bottom', 18.00, 'image/productImage/placeholder.svg', 'Standard seat ticket for TGV cinemas.', 'N/A', 'One size'),
('TGV Movie Ticket - IMAX', 'TGV', 'Ultraman Arc', 'TGV', 'Bottom', 35.00, 'image/productImage/placeholder.svg', 'IMAX experience ticket for TGV cinemas.', 'N/A', 'One size'),
('Ultraman TGV Keychain', 'TGV', 'Ultraman Blazar', 'TntCo', 'Accessories', 19.90, 'image/productImage/placeholder.svg', 'TGV limited keychain charm.', 'Wipe with dry cloth.', 'One size'),
('Ultraman TGV Socks', 'TGV', 'Ultraman Arc', 'Keynote', 'Accessories', 24.90, 'image/productImage/placeholder.svg', 'TGV edition patterned socks.', 'Machine wash cold.', 'Free size'),
('Ultraman TGV Bracelet', 'TGV', 'Ultraman Blazar', 'Double 7', 'Accessories', 69.90, 'image/productImage/placeholder.svg', 'Leather bracelet with Ultraman metal tag.', 'Keep dry. Condition leather monthly.', 'Adjustable'),

-- Dadi Cinema Products
('Ultraman Dadi Classic Tee', 'Dadi Cinema', 'Ultraman Tiga', 'Double 7', 'Top', 49.90, 'image/productImage/placeholder.svg', 'Dadi Cinema exclusive Ultraman Tiga tee.', 'Machine wash cold.', 'S-XL'),
('Ultraman Dadi Hoodie', 'Dadi Cinema', 'Ultraman Tiga', 'Double 7', 'Top', 89.90, 'image/productImage/placeholder.svg', 'Warm fleece hoodie with Tiga emblem.', 'Machine wash cold inside out.', 'Relaxed fit'),
('Ultraman Dadi Jacket', 'Dadi Cinema', 'Ultraman Dyna', 'Double 7', 'Top', 129.90, 'image/productImage/placeholder.svg', 'Dadi x Ultraman windbreaker.', 'Gentle wash.', 'True to size'),
('Dadi Movie Ticket - Standard', 'Dadi Cinema', 'Ultraman Tiga', 'Dadi Cinema', 'Bottom', 14.00, 'image/productImage/placeholder.svg', 'Standard seat for Dadi Cinema.', 'N/A', 'One size'),
('Dadi Movie Ticket - VIP', 'Dadi Cinema', 'Ultraman Dyna', 'Dadi Cinema', 'Bottom', 30.00, 'image/productImage/placeholder.svg', 'VIP lounge seat ticket.', 'N/A', 'One size'),
('Ultraman Dadi Keychain', 'Dadi Cinema', 'Ultraman Tiga', 'Rf Double 7', 'Accessories', 19.90, 'image/productImage/placeholder.svg', 'Dadi edition Ultraman keychain.', 'Wipe clean.', 'One size'),
('Ultraman Dadi Socks', 'Dadi Cinema', 'Ultraman Dyna', 'Tntco', 'Accessories', 24.90, 'image/productImage/placeholder.svg', 'Dadi cinema themed socks.', 'Machine wash cold.', 'Free size'),
('Ultraman Dadi Ring', 'Dadi Cinema', 'Ultraman Tiga', 'Double 7', 'Accessories', 79.90, 'image/productImage/placeholder.svg', 'Sterling silver Ultraman ring.', 'Avoid chemicals. Store in pouch.', 'Sizes 7-10');

-- Product sizes for apparel (tickets get one "Standard" size)
INSERT INTO product_size (product_id, size, stock, preview) 
SELECT product_id, 'S', 20, NULL FROM products WHERE category = 'Top'
UNION ALL SELECT product_id, 'M', 30, NULL FROM products WHERE category = 'Top'
UNION ALL SELECT product_id, 'L', 25, NULL FROM products WHERE category = 'Top'
UNION ALL SELECT product_id, 'XL', 15, NULL FROM products WHERE category = 'Top';

INSERT INTO product_size (product_id, size, stock, preview)
SELECT product_id, 'Standard', 100, NULL FROM products WHERE category IN ('Bottom', 'Ticket');

INSERT INTO product_size (product_id, size, stock, preview)
SELECT product_id, 'Free Size', 50, NULL FROM products WHERE category = 'Accessories' AND product_name NOT LIKE '%Ring%';

INSERT INTO product_size (product_id, size, stock, preview)
SELECT product_id, sz, 10, NULL FROM products 
CROSS JOIN (SELECT '7' AS sz UNION SELECT '8' UNION SELECT '9' UNION SELECT '10') sizes
WHERE product_name LIKE '%Ring%';
