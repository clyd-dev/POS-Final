-- ============================================================
-- Restaurant POS - Database Schema & Seed Data
-- Database: db_pos
-- Compatible with MySQL 5.7+ / MariaDB 10.2+
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_pos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE db_pos;

-- ------------------------------------------------------------
-- Users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    role ENUM('Admin', 'Cashier') NOT NULL DEFAULT 'Cashier',
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Menu items
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS menu_items (
    menu_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Burger', 'Pizza', 'Pasta', 'Fries', 'Drinks', 'Dessert') NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    image_mime VARCHAR(50) NULL,
    image_data MEDIUMBLOB NULL,
    status ENUM('Available', 'Unavailable') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (price >= 0),
    CHECK (stock >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Orders
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    customer_name VARCHAR(100),
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Cash', 'Card', 'Digital Wallet') NOT NULL,
    payment_status ENUM('Paid', 'Pending') DEFAULT 'Paid',
    order_status ENUM('Completed', 'Cancelled', 'Pending') DEFAULT 'Completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,
    CHECK (total_amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Order items
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu_items(menu_id) ON DELETE RESTRICT,
    CHECK (quantity > 0),
    CHECK (price >= 0),
    CHECK (subtotal >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Inventory
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inventory (
    inventory_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(20) NOT NULL,
    reorder_level INT DEFAULT 10,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (quantity >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Daily sales summary (used by reports/dashboard)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sales_summary (
    summary_id INT AUTO_INCREMENT PRIMARY KEY,
    sale_date DATE NOT NULL,
    total_orders INT DEFAULT 0,
    total_revenue DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (sale_date),
    CHECK (total_orders >= 0),
    CHECK (total_revenue >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Server-side sessions (used on serverless hosts such as Vercel)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    data MEDIUMBLOB NOT NULL,
    last_activity INT NOT NULL,
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Seed data
-- Default login: admin / admin123  (change after first login)
-- ============================================================
INSERT INTO users (username, password, full_name, email, role, status)
SELECT 'admin',
       '$2y$10$tV/EIgXD/VYYjzFttizHd.UETVaq3Tg/Tblnw4Ozz/M3S.YOEDIrW',
       'System Administrator',
       'admin@pos.local',
       'Admin',
       'Active'
FROM (SELECT 1) AS seed
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- Sample menu items (only inserted when the table is empty)
INSERT INTO menu_items (name, category, description, price, stock, image)
SELECT * FROM (
    SELECT 'Delicious Pizza'  AS name, 'Pizza'  AS category, 'A flavorful pizza made with fresh ingredients and rich cheese.' AS description, 20.00 AS price, 50 AS stock, 'f1.png' AS image
    UNION ALL SELECT 'Delicious Burger', 'Burger', 'A juicy burger topped with fresh vegetables and special sauce.', 15.00, 40, 'f2.png'
    UNION ALL SELECT 'Cheesy Pizza', 'Pizza', 'A classic cheesy pizza with a crispy crust and savory toppings.', 17.00, 45, 'f3.png'
    UNION ALL SELECT 'Delicious Pasta', 'Pasta', 'Creamy and delicious pasta cooked with quality herbs and spices.', 18.00, 35, 'f4.png'
    UNION ALL SELECT 'French Fries', 'Fries', 'Crispy and golden fries served fresh and hot.', 10.00, 60, 'f5.png'
    UNION ALL SELECT 'Tomato Pizza', 'Pizza', 'A well-seasoned pizza with a rich tomato base and melted cheese.', 15.00, 50, 'f6.png'
    UNION ALL SELECT 'Tasty Burger', 'Burger', 'A tasty grilled burger packed with flavor and freshness.', 12.00, 40, 'f7.png'
    UNION ALL SELECT 'Beef Burger', 'Burger', 'A flavorful burger prepared with tender meat and tasty toppings.', 14.00, 35, 'f8.png'
    UNION ALL SELECT 'Creamy Pasta', 'Pasta', 'A delightful pasta dish served with a creamy savory sauce.', 10.00, 30, 'f9.png'
) AS sample_menu
WHERE NOT EXISTS (SELECT 1 FROM menu_items);

-- Sample inventory (only inserted when the table is empty)
INSERT INTO inventory (item_name, quantity, unit, reorder_level)
SELECT * FROM (
    SELECT 'Burger Buns' AS item_name, 120 AS quantity, 'pcs' AS unit, 30 AS reorder_level
    UNION ALL SELECT 'Ground Beef', 8, 'kg', 10
    UNION ALL SELECT 'Mozzarella Cheese', 15, 'kg', 5
    UNION ALL SELECT 'Pasta Noodles', 25, 'kg', 10
    UNION ALL SELECT 'Potatoes', 40, 'kg', 15
) AS sample_inventory
WHERE NOT EXISTS (SELECT 1 FROM inventory);
