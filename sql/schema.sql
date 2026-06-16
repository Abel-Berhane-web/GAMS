-- GAMS Schema - Clean rebuild
DROP DATABASE IF EXISTS gams_db;
CREATE DATABASE gams_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gams_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','office_head','farmer','buyer') NOT NULL,
    status ENUM('pending','active','suspended','rejected') DEFAULT 'pending',
    language ENUM('en','am') DEFAULT 'en',
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    woreda VARCHAR(100) DEFAULT NULL,
    kebele VARCHAR(100) DEFAULT NULL,
    email_verified_at DATETIME DEFAULT NULL,
    must_change_password TINYINT(1) DEFAULT 0,
    temp_password_flag TINYINT(1) DEFAULT 0,
    last_login DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE farmer_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    national_id_image VARCHAR(255) DEFAULT NULL,
    farm_location VARCHAR(255) DEFAULT NULL,
    kebele VARCHAR(100) DEFAULT NULL,
    woreda VARCHAR(100) DEFAULT NULL,
    product_types VARCHAR(255) DEFAULT NULL,
    verification_status ENUM('pending','approved','rejected') DEFAULT 'pending',
    verified_by INT DEFAULT NULL,
    verified_at DATETIME DEFAULT NULL,
    verification_notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    category_id INT DEFAULT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    quantity DECIMAL(12,2) DEFAULT 0,
    unit VARCHAR(20) DEFAULT 'kg',
    price DECIMAL(12,2) NOT NULL,
    min_order DECIMAL(12,2) DEFAULT 1,
    location VARCHAR(255) DEFAULT NULL,
    is_organic TINYINT(1) DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('active','inactive','sold_out') DEFAULT 'active',
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE wallets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    balance DECIMAL(14,2) DEFAULT 0.00,
    total_earned DECIMAL(14,2) DEFAULT 0.00,
    total_spent DECIMAL(14,2) DEFAULT 0.00,
    total_withdrawn DECIMAL(14,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wallet_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wallet_id INT NOT NULL,
    user_id INT NOT NULL,
    type ENUM('deposit','withdrawal','payment','earning','refund','commission') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    fee DECIMAL(12,2) DEFAULT 0.00,
    balance_before DECIMAL(14,2) DEFAULT 0.00,
    balance_after DECIMAL(14,2) DEFAULT 0.00,
    reference VARCHAR(50) DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL,
    related_order_id INT DEFAULT NULL,
    status ENUM('pending','completed','failed') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    buyer_id INT NOT NULL,
    farmer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    buyer_commission DECIMAL(12,2) DEFAULT 0.00,
    farmer_commission DECIMAL(12,2) DEFAULT 0.00,
    shipping_fee DECIMAL(12,2) DEFAULT 0.00,
    delivery_method ENUM('self_pickup','platform_delivery','farmer_delivery') DEFAULT 'self_pickup',
    shipping_zone VARCHAR(50) DEFAULT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    farmer_net DECIMAL(12,2) NOT NULL,
    status ENUM('pending','confirmed','delivered','received','cancelled','disputed') DEFAULT 'pending',
    delivery_address TEXT DEFAULT NULL,
    buyer_lat DECIMAL(10,7) DEFAULT NULL,
    buyer_lng DECIMAL(10,7) DEFAULT NULL,
    confirmed_at DATETIME DEFAULT NULL,
    delivered_at DATETIME DEFAULT NULL,
    received_at DATETIME DEFAULT NULL,
    cancelled_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id),
    FOREIGN KEY (farmer_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE commissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    buyer_commission DECIMAL(12,2) DEFAULT 0.00,
    farmer_commission DECIMAL(12,2) DEFAULT 0.00,
    total_commission DECIMAL(12,2) DEFAULT 0.00,
    buyer_rate DECIMAL(5,2) DEFAULT 3.00,
    farmer_rate DECIMAL(5,2) DEFAULT 3.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE chapa_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tx_ref VARCHAR(50) NOT NULL UNIQUE,
    amount DECIMAL(12,2) NOT NULL,
    currency VARCHAR(5) DEFAULT 'ETB',
    payment_type ENUM('deposit','withdrawal') DEFAULT 'deposit',
    status ENUM('pending','success','failed') DEFAULT 'pending',
    chapa_reference VARCHAR(100) DEFAULT NULL,
    payment_method VARCHAR(50) DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE daily_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commodity_name VARCHAR(100) NOT NULL,
    category_id INT DEFAULT NULL,
    price DECIMAL(12,2) NOT NULL,
    unit VARCHAR(20) DEFAULT 'kg',
    price_date DATE NOT NULL,
    uploaded_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE otp_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    code VARCHAR(10) NOT NULL,
    purpose ENUM('registration','password_reset','verification') DEFAULT 'registration',
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(20) DEFAULT 'info',
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) DEFAULT NULL,
    entity_id INT DEFAULT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE shipping_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zone_name VARCHAR(50) NOT NULL,
    min_distance_km DECIMAL(8,2) DEFAULT 0,
    max_distance_km DECIMAL(8,2) DEFAULT 0,
    flat_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    updated_by INT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== SEED DATA =====================

INSERT INTO settings (setting_key, setting_value, description) VALUES
('buyer_commission_rate', '3', 'Commission rate charged to buyers (%)'),
('farmer_commission_rate', '3', 'Commission rate deducted from farmers (%)'),
('cashout_fee_rate', '3', 'Fee for wallet withdrawals (%)'),
('min_withdrawal_amount', '300', 'Minimum withdrawal amount in ETB');

-- Default shipping zones for Gondar region
INSERT INTO shipping_zones (zone_name, min_distance_km, max_distance_km, flat_fee) VALUES
('Self-Pickup', 0, 0, 0.00),
('Gondar City', 0, 10, 50.00),
('Nearby Woredas', 10, 30, 100.00),
('Medium Distance', 30, 80, 200.00),
('Far Woredas', 80, 999, 350.00);

INSERT INTO categories (name) VALUES
('Grains & Cereals'),('Vegetables'),('Fruits'),('Pulses & Legumes'),
('Oilseeds'),('Spices'),('Dairy & Animal Products'),('Honey & Beverages');

-- password = "password"
SET @pwd = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- Admin
INSERT INTO users (full_name,email,phone,password,role,status,email_verified_at) VALUES
('System Admin','admin@gams.gov.et','0911000001',@pwd,'admin','active',NOW());
SET @admin_id = LAST_INSERT_ID();
INSERT INTO wallets (user_id,balance) VALUES (@admin_id,0);

-- Office Head (single officer who does everything)
INSERT INTO users (full_name,email,phone,password,role,status,email_verified_at) VALUES
('Dr. Abebe Kebede','officer@gams.gov.et','0911000002',@pwd,'office_head','active',NOW());
SET @oh_id = LAST_INSERT_ID();
INSERT INTO wallets (user_id,balance) VALUES (@oh_id,0);

-- 10 Farmers
INSERT INTO users (full_name,email,phone,password,role,status,email_verified_at) VALUES
('Bekele Tadesse','farmer1@gams.gov.et','0912000001',@pwd,'farmer','active',NOW()),
('Almaz Worku','farmer2@gams.gov.et','0912000002',@pwd,'farmer','active',NOW()),
('Tesfaye Girma','farmer3@gams.gov.et','0912000003',@pwd,'farmer','active',NOW()),
('Hana Mulugeta','farmer4@gams.gov.et','0912000004',@pwd,'farmer','active',NOW()),
('Dereje Asefa','farmer5@gams.gov.et','0912000005',@pwd,'farmer','active',NOW()),
('Meseret Yohannes','farmer6@gams.gov.et','0912000006',@pwd,'farmer','active',NOW()),
('Abdi Hussien','farmer7@gams.gov.et','0912000007',@pwd,'farmer','active',NOW()),
('Fatuma Ahmed','farmer8@gams.gov.et','0912000008',@pwd,'farmer','active',NOW()),
('Kebede Alemu','farmer9@gams.gov.et','0912000009',@pwd,'farmer','active',NOW()),
('Tigist Demeke','farmer10@gams.gov.et','0912000010',@pwd,'farmer','active',NOW());

SET @f1 = @oh_id + 1;
SET @f2 = @oh_id + 2;
SET @f3 = @oh_id + 3;
SET @f4 = @oh_id + 4;
SET @f5 = @oh_id + 5;
SET @f6 = @oh_id + 6;
SET @f7 = @oh_id + 7;
SET @f8 = @oh_id + 8;
SET @f9 = @oh_id + 9;
SET @f10 = @oh_id + 10;

INSERT INTO wallets (user_id,balance) VALUES
(@f1,5000),(@f2,3000),(@f3,4500),(@f4,2000),(@f5,6000),
(@f6,3500),(@f7,4000),(@f8,2500),(@f9,5500),(@f10,1500);

INSERT INTO farmer_details (user_id,farm_location,kebele,woreda,product_types,verification_status,verified_by,verified_at) VALUES
(@f1,'Azezo area','Kebele 05','Central Gondar','Teff, Wheat','approved',@oh_id,NOW()),
(@f2,'Maksegnit','Kebele 08','Central Gondar','Barley, Chickpea','approved',@oh_id,NOW()),
(@f3,'Gondar Zuria','Kebele 12','Central Gondar','Maize, Sorghum','approved',@oh_id,NOW()),
(@f4,'Debark','Kebele 03','North Gondar','Wheat, Barley','approved',@oh_id,NOW()),
(@f5,'Lay Armachiho','Kebele 07','West Gondar','Sesame, Soybean','approved',@oh_id,NOW()),
(@f6,'Dembia','Kebele 11','Central Gondar','Teff, Lentils','approved',@oh_id,NOW()),
(@f7,'Wegera','Kebele 02','Central Gondar','Potato, Onion','approved',@oh_id,NOW()),
(@f8,'Alefa','Kebele 09','West Gondar','Honey, Pepper','approved',@oh_id,NOW()),
(@f9,'Takusa','Kebele 06','Central Gondar','Rice, Niger seed','approved',@oh_id,NOW()),
(@f10,'Chilga','Kebele 04','Central Gondar','Tomato, Pepper','approved',@oh_id,NOW());

-- 10 Buyers
INSERT INTO users (full_name,email,phone,password,role,status,email_verified_at) VALUES
('Sara Mohammed','buyer1@gams.gov.et','0913000001',@pwd,'buyer','active',NOW()),
('Yohannes Gebre','buyer2@gams.gov.et','0913000002',@pwd,'buyer','active',NOW()),
('Meron Tadesse','buyer3@gams.gov.et','0913000003',@pwd,'buyer','active',NOW()),
('Abel Berhane','buyer4@gams.gov.et','0913000004',@pwd,'buyer','active',NOW()),
('Selam Fikre','buyer5@gams.gov.et','0913000005',@pwd,'buyer','active',NOW()),
('Daniel Haile','buyer6@gams.gov.et','0913000006',@pwd,'buyer','active',NOW()),
('Rahel Tekle','buyer7@gams.gov.et','0913000007',@pwd,'buyer','active',NOW()),
('Muhammed Ali','buyer8@gams.gov.et','0913000008',@pwd,'buyer','active',NOW()),
('Helen Abera','buyer9@gams.gov.et','0913000009',@pwd,'buyer','active',NOW()),
('Biruk Getachew','buyer10@gams.gov.et','0913000010',@pwd,'buyer','active',NOW());

SET @b1 = @f10 + 1;
SET @b2 = @f10 + 2;
SET @b3 = @f10 + 3;
SET @b4 = @f10 + 4;
SET @b5 = @f10 + 5;
SET @b6 = @f10 + 6;
SET @b7 = @f10 + 7;
SET @b8 = @f10 + 8;
SET @b9 = @f10 + 9;
SET @b10 = @f10 + 10;

INSERT INTO wallets (user_id,balance) VALUES
(@b1,10000),(@b2,8000),(@b3,15000),(@b4,12000),(@b5,7000),
(@b6,9000),(@b7,11000),(@b8,6000),(@b9,13000),(@b10,8500);

-- Products (2 per farmer = 20 products)
INSERT INTO products (farmer_id,category_id,name,description,quantity,unit,price,min_order,location,is_organic,status) VALUES
(@f1,1,'Premium White Teff','High-quality white teff, clean and sorted.',500,'kg',85.00,10,'Azezo',1,'active'),
(@f1,1,'Red Wheat Grain','Locally grown red wheat for bread and injera.',800,'kg',55.00,25,'Azezo',0,'active'),
(@f2,1,'Highland Barley','Premium barley from Maksegnit highlands.',600,'kg',48.00,20,'Maksegnit',0,'active'),
(@f2,4,'Organic Chickpea','Chemical-free chickpeas, rich in protein.',300,'kg',75.00,10,'Maksegnit',1,'active'),
(@f3,1,'Yellow Maize','Sun-dried maize, animal feed grade.',1000,'kg',30.00,50,'Gondar Zuria',0,'active'),
(@f3,1,'White Sorghum','Clean sorghum grain for local beer and food.',400,'kg',35.00,20,'Gondar Zuria',0,'active'),
(@f4,1,'Durum Wheat','Bread wheat from Debark highlands.',700,'kg',60.00,25,'Debark',0,'active'),
(@f4,1,'Black Barley','Traditional highland barley variety.',350,'kg',52.00,15,'Debark',1,'active'),
(@f5,5,'White Sesame','Export-quality white sesame seeds.',200,'kg',120.00,10,'Lay Armachiho',0,'active'),
(@f5,4,'Soybean','High-protein soybean for processing.',500,'kg',65.00,20,'Lay Armachiho',0,'active'),
(@f6,1,'Mixed Teff','Red and white teff blend.',450,'kg',72.00,15,'Dembia',0,'active'),
(@f6,4,'Red Lentils','Small red lentils, fast cooking.',250,'kg',90.00,5,'Dembia',1,'active'),
(@f7,2,'Fresh Potatoes','Freshly harvested potatoes.',800,'kg',25.00,20,'Wegera',0,'active'),
(@f7,2,'Red Onions','Large red onions, well cured.',600,'kg',35.00,10,'Wegera',0,'active'),
(@f8,8,'Pure Forest Honey','Raw unprocessed honey from Alefa.',50,'kg',350.00,1,'Alefa',1,'active'),
(@f8,6,'Ground Berbere','Traditional berbere spice blend.',80,'kg',250.00,1,'Alefa',0,'active'),
(@f9,1,'Upland Rice','Locally grown paddy rice.',300,'kg',45.00,20,'Takusa',0,'active'),
(@f9,5,'Niger Seed','Black niger seed for oil extraction.',150,'kg',80.00,5,'Takusa',0,'active'),
(@f10,2,'Fresh Tomatoes','Vine-ripened tomatoes.',200,'kg',40.00,5,'Chilga',1,'active'),
(@f10,6,'Hot Green Pepper','Fresh green chili peppers.',100,'kg',60.00,3,'Chilga',0,'active');

-- Daily prices
INSERT INTO daily_prices (commodity_name,category_id,price,unit,price_date,uploaded_by) VALUES
('Teff (White)',1,85.00,'kg',CURDATE(),@oh_id),
('Teff (Red)',1,70.00,'kg',CURDATE(),@oh_id),
('Wheat',1,55.00,'kg',CURDATE(),@oh_id),
('Barley',1,48.00,'kg',CURDATE(),@oh_id),
('Chickpea',4,75.00,'kg',CURDATE(),@oh_id),
('Tomato',2,40.00,'kg',CURDATE(),@oh_id),
('Onion',2,35.00,'kg',CURDATE(),@oh_id),
('Honey',8,350.00,'kg',CURDATE(),@oh_id);

-- ===================== 5 COMPLETED TRANSACTIONS =====================
-- Order 1: Buyer1 buys 50kg Teff from Farmer1 (product id=1, price=85)
-- subtotal=4250, buyer_comm=127.50, farmer_comm=127.50, total=4377.50, farmer_net=4122.50
INSERT INTO orders (order_number,buyer_id,farmer_id,product_id,quantity,unit_price,subtotal,buyer_commission,farmer_commission,total_amount,farmer_net,status,confirmed_at,delivered_at,received_at,created_at) VALUES
('ORD-10000001',@b1,@f1,1,50,85.00,4250.00,127.50,127.50,4377.50,4122.50,'received',NOW(),NOW(),NOW(),DATE_SUB(NOW(),INTERVAL 5 DAY));
INSERT INTO commissions (order_id,buyer_commission,farmer_commission,total_commission,buyer_rate,farmer_rate) VALUES (1,127.50,127.50,255.00,3,3);

-- Order 2: Buyer2 buys 30kg Chickpea from Farmer2 (product id=4, price=75)
-- subtotal=2250, buyer_comm=67.50, farmer_comm=67.50, total=2317.50, farmer_net=2182.50
INSERT INTO orders (order_number,buyer_id,farmer_id,product_id,quantity,unit_price,subtotal,buyer_commission,farmer_commission,total_amount,farmer_net,status,confirmed_at,delivered_at,received_at,created_at) VALUES
('ORD-10000002',@b2,@f2,4,30,75.00,2250.00,67.50,67.50,2317.50,2182.50,'received',NOW(),NOW(),NOW(),DATE_SUB(NOW(),INTERVAL 4 DAY));
INSERT INTO commissions (order_id,buyer_commission,farmer_commission,total_commission,buyer_rate,farmer_rate) VALUES (2,67.50,67.50,135.00,3,3);

-- Order 3: Buyer3 buys 100kg Maize from Farmer3 (product id=5, price=30)
-- subtotal=3000, buyer_comm=90, farmer_comm=90, total=3090, farmer_net=2910
INSERT INTO orders (order_number,buyer_id,farmer_id,product_id,quantity,unit_price,subtotal,buyer_commission,farmer_commission,total_amount,farmer_net,status,confirmed_at,delivered_at,received_at,created_at) VALUES
('ORD-10000003',@b3,@f3,5,100,30.00,3000.00,90.00,90.00,3090.00,2910.00,'received',NOW(),NOW(),NOW(),DATE_SUB(NOW(),INTERVAL 3 DAY));
INSERT INTO commissions (order_id,buyer_commission,farmer_commission,total_commission,buyer_rate,farmer_rate) VALUES (3,90.00,90.00,180.00,3,3);

-- Order 4: Buyer4 buys 5kg Honey from Farmer8 (product id=15, price=350)
-- subtotal=1750, buyer_comm=52.50, farmer_comm=52.50, total=1802.50, farmer_net=1697.50
INSERT INTO orders (order_number,buyer_id,farmer_id,product_id,quantity,unit_price,subtotal,buyer_commission,farmer_commission,total_amount,farmer_net,status,confirmed_at,delivered_at,received_at,created_at) VALUES
('ORD-10000004',@b4,@f8,15,5,350.00,1750.00,52.50,52.50,1802.50,1697.50,'received',NOW(),NOW(),NOW(),DATE_SUB(NOW(),INTERVAL 2 DAY));
INSERT INTO commissions (order_id,buyer_commission,farmer_commission,total_commission,buyer_rate,farmer_rate) VALUES (4,52.50,52.50,105.00,3,3);

-- Order 5: Buyer5 buys 20kg Red Lentils from Farmer6 (product id=12, price=90)
-- subtotal=1800, buyer_comm=54, farmer_comm=54, total=1854, farmer_net=1746
INSERT INTO orders (order_number,buyer_id,farmer_id,product_id,quantity,unit_price,subtotal,buyer_commission,farmer_commission,total_amount,farmer_net,status,confirmed_at,delivered_at,received_at,created_at) VALUES
('ORD-10000005',@b5,@f6,12,20,90.00,1800.00,54.00,54.00,1854.00,1746.00,'received',NOW(),NOW(),NOW(),DATE_SUB(NOW(),INTERVAL 1 DAY));
INSERT INTO commissions (order_id,buyer_commission,farmer_commission,total_commission,buyer_rate,farmer_rate) VALUES (5,54.00,54.00,108.00,3,3);

-- Update wallet balances for completed orders
UPDATE wallets SET balance = balance - 4377.50, total_spent = total_spent + 4377.50 WHERE user_id = @b1;
UPDATE wallets SET balance = balance + 4122.50, total_earned = total_earned + 4122.50 WHERE user_id = @f1;
UPDATE wallets SET balance = balance - 2317.50, total_spent = total_spent + 2317.50 WHERE user_id = @b2;
UPDATE wallets SET balance = balance + 2182.50, total_earned = total_earned + 2182.50 WHERE user_id = @f2;
UPDATE wallets SET balance = balance - 3090.00, total_spent = total_spent + 3090.00 WHERE user_id = @b3;
UPDATE wallets SET balance = balance + 2910.00, total_earned = total_earned + 2910.00 WHERE user_id = @f3;
UPDATE wallets SET balance = balance - 1802.50, total_spent = total_spent + 1802.50 WHERE user_id = @b4;
UPDATE wallets SET balance = balance + 1697.50, total_earned = total_earned + 1697.50 WHERE user_id = @f8;
UPDATE wallets SET balance = balance - 1854.00, total_spent = total_spent + 1854.00 WHERE user_id = @b5;
UPDATE wallets SET balance = balance + 1746.00, total_earned = total_earned + 1746.00 WHERE user_id = @f6;

-- Office wallet gets all commissions: 255+135+180+105+108 = 783 ETB
UPDATE wallets SET balance = balance + 783.00, total_earned = total_earned + 783.00 WHERE user_id = @oh_id;

-- Update product quantities
UPDATE products SET quantity = quantity - 50 WHERE id = 1;
UPDATE products SET quantity = quantity - 30 WHERE id = 4;
UPDATE products SET quantity = quantity - 100 WHERE id = 5;
UPDATE products SET quantity = quantity - 5 WHERE id = 15;
UPDATE products SET quantity = quantity - 20 WHERE id = 12;

-- Sample notifications
INSERT INTO notifications (user_id,title,message,type,link) VALUES
(@f1,'Order Received','You received order #ORD-10000001 for 50kg Teff.','order','/farmer/orders'),
(@f2,'Order Received','You received order #ORD-10000002 for 30kg Chickpea.','order','/farmer/orders'),
(@b1,'Order Completed','Your order #ORD-10000001 has been delivered.','success','/buyer/orders'),
(@b2,'Order Completed','Your order #ORD-10000002 has been delivered.','success','/buyer/orders'),
(@oh_id,'Commission Earned','Total commission of 783.00 ETB from 5 orders.','info','/staff/commission');

SELECT 'GAMS Schema created successfully!' AS status;
SELECT CONCAT(COUNT(*),' users') AS seeded FROM users;
SELECT CONCAT(COUNT(*),' products') AS seeded FROM products;
SELECT CONCAT(COUNT(*),' orders') AS seeded FROM orders;
