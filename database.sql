CREATE DATABASE IF NOT EXISTS task4_bookstore;
USE task4_bookstore;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(60) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_title (title)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Completed','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Default Admin (sandeepk572y@gmail.com / password123)
INSERT INTO users (full_name, email, password, role)
VALUES ('Sandeep Kumar', 'sandeepk572y@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample Books
INSERT INTO books (title, author, category, price, stock) VALUES
('Clean Code', 'Robert C. Martin', 'Programming', 499.00, 15),
('PHP & MySQL Web Development', 'Luke Welling', 'Web Dev', 650.00, 12),
('JavaScript: The Good Parts', 'Douglas Crockford', 'Web Dev', 399.00, 20),
('Introduction to Algorithms', 'Thomas H. Cormen', 'CS Core', 899.00, 8),
('Database System Concepts', 'Abraham Silberschatz', 'CS Core', 750.00, 10),
('Design Patterns', 'Erich Gamma', 'Programming', 599.00, 7);
