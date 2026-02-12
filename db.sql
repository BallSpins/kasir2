CREATE DATABASE kasirlsp3
USE kasirlsp3

CREATE TABLE categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL
);

INSERT INTO categories (id, name) VALUES (1, "tanpa kategori");

CREATE TABLE products (
  id INT PRIMARY KEY AUTO_INCREMENT,
  sku VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(50) NOT NULL,
  price INT NOT NULL,
  stock INT NOT NULL,
  category_id INT DEFAULT 1,

  FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO products (name, price, stock) VALUES
("pisang", 2000, 20),
("apel", 2200, 29),
("jeruk", 200, 4);

CREATE TABLE customers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  phone_number VARCHAR(20) NOT NULL,

  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password TEXT NOT NULL
);

INSERT INTO admin (username, password) VALUES ("admin", "admin");

CREATE TABLE transactions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  products JSON NOT NULL,
  customer_id INT,
  total_price INT NOT NULL,
  total_paid INT NOT NULL,
  change INT NOT NULL,
  total_qty INT NOT NULL,

  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id)
);


-- NOTABLE QUERIES

-- DASHBOARD QUERIES
-- PELANGGAN ALL TIME
SELECT COUNT(id) AS count FROM customers;

-- PELANGGAN BULAN INI
SELECT COUNT(id) AS count FROM customers
WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
AND YEAR(created_at) = YEAR(CURRENT_DATE());

-- PENGHASILAN HARI INI
SELECT SUM(total_price) AS sum FROM transactions
WHERE DATE(created_at) = CURRENT_DATE();

-- PENGHASILAN BULAN INI
SELECT SUM(total_price) AS sum FROM transactions
WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
AND YEAR(created_at) = YEAR(CURRENT_DATE());

-- STOCK SELURUH BARANG TERSEDIA
SELECT SUM(stock) AS sum FROM products;

-- STOCK TERJUAL BULAN INI
SELECT SUM(total_qty) AS sum FROM transactions
WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
AND YEAR(created_at) = YEAR(CURRENT_DATE());

-- JOIN QUERIES
-- GET ALL PRODUCTS
SELECT p.id, p.name, p.price, p.stock, c.name
FROM products p
LEFT JOIN categories c
ON p.category_id = c.id;

-- GET ALL TRANSACTIONS
SELECT t.id, t.total_price, t.total_qty, t.created_at, c.name AS customer_name
FROM transactions t
LEFT JOIN customers c
ON p.customer_id = c.id


-- CATEGORIES SELECT QUERIES
SELECT id, name FROM categories WHERE id > 1; -- id 1 adalah default value

SELECT id, name FROM categories WHERE id > 1 AND id = ?; -- id 1 adalah default value
