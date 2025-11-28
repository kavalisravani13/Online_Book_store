CREATE DATABASE bookstore;
USE bookstore;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50),
  password VARCHAR(50),
  email VARCHAR(100),
  phone VARCHAR(15)
);
