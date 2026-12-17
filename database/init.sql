CREATE DATABASE IF NOT EXISTS book_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(32) NOT NULL UNIQUE,
    category_id INT UNSIGNED NOT NULL,
    year_published SMALLINT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO categories (name) VALUES
    ('Programming'),
    ('Databases'),
    ('Networking'),
    ('Fiction'),
    ('Software Engineering')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('Clean Code', 'Robert C. Martin', '9780132350884', 1, 2008, 4),
    ('Database System Concepts', 'Abraham Silberschatz', '9780078022159', 2, 2019, 3),
    ('The Pragmatic Programmer', 'Andrew Hunt', '9780135957059', 5, 2019, 5),
    ('Noli Me Tangere', 'Jose Rizal', '9780143107651', 4, 1887, 2);
