-- Active: 1779049644382@@127.0.0.1@3306@shop
create database shop;
DROP DATABASE shop;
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
DROP TABLE order_items;
CREATE TABLE order_items (
    id int PRIMARY KEY AUTO_INCREMENT ,
    quantity INT,
    order_id INT,
    product_id INT,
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
INSERT INTO order_items (quantity,order_id, product_id)
VALUES
(1, 1, 1),
(1, 2, 2),
(2, 3, 1);
SELECT * FROM users;
select users.id,users.name,count(*),SUM(orders.amount) from users 
join orders on users.id=orders.user_id 
group by users.name;
select products.name,order_items.order_id,order_items.quantity from products 
join order_items on products.id=order_items.product_id