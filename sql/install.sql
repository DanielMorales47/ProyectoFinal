DROP DATABASE IF EXISTS restaurante_db;
CREATE DATABASE restaurante_db CHARACTER SET utf8mb4;
USE restaurante_db;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) UNIQUE,
 password VARCHAR(255),
 fullname VARCHAR(100),
 role ENUM('admin','staff') DEFAULT 'admin',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150),
 description TEXT,
 price DECIMAL(10,2),
 category VARCHAR(80),
 image VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(username,password,fullname) VALUES
('admin', '$2y$10$wWjE2b0I0mR6g0k3b3MZ5eVxJwKJZcLxYt6Z3m3k9q4Gk2h1QbY5','Administrador');

INSERT INTO products(name,description,price,category) VALUES
('Hamburguesa Clásica','Carne 150g con queso.',3.50,'Hamburguesas'),
('Papas Fritas','Porción mediana.',1.50,'Acompañamientos'),
('Hot Dog','Pan suave con salchicha.',2.00,'Hot Dogs'),
('Combo Familiar','Pack 2 hamburguesas + 2 bebidas.',9.99,'Combos');