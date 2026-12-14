CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10, 0) NOT NULL
);

INSERT INTO books (title, author, price) VALUES
('Lap trinh PHP co ban', 'Nguyen Van A', 85000),
('Thuc hanh Git va CI/CD', 'Tran Thi B', 120000),
('Nhap mon Docker', 'Le Van C', 95000);