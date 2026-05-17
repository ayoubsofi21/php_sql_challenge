create database shop;
use  shop;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(10,2),
    paid BOOLEAN,

    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);
CREATE TABLE order_items (
    order_id INT,
    product_id INT,
    quantity INT,

    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
INSERT INTO users (name)
VALUES
('Ayoub'),
('Sara'),
('Yassine');
INSERT INTO orders (user_id, amount, paid)
VALUES
(1, 200.50, 1),
(1, 150.00, 0),
(2, 300.00, 1),
(3, 100.00, 1);
INSERT INTO products (name)
VALUES
('Laptop'),
('Mouse'),
('Keyboard');
INSERT INTO order_items (order_id, product_id, quantity)
VALUES
(1, 1, 1),
(1, 2, 2),
(2, 3, 1),
(3, 2, 1),
(4, 1, 1);
SELECT * FROM users;
