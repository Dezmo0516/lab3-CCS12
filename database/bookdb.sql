CREATE DATABASE IF NOT EXISTS bookdb;
USE bookdb;

CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  year_published INT,
  genre VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, year_published, genre) VALUES
('Noli Me Tangere', 'Jose Rizal', 1887, 'Novel'),
('El Filibusterismo', 'Jose Rizal', 1891, 'Novel'),
('The Pragmatic Programmer', 'Andrew Hunt', 1999, 'Technology');
