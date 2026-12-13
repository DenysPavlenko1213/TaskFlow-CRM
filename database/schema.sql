SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    role ENUM('manager', 'client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('new', 'in_progress', 'resolved') DEFAULT 'new',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, role) VALUES 
('Jan Kowalski', 'jan@firma.pl', 'client'),
('Anna Nowak', 'anna@vecler.com', 'manager');

INSERT INTO tickets (user_id, title, description, status, priority) VALUES 
(1, 'Błąd logowania w panelu klienta', 'Po wpisaniu hasła pojawia się błąd 500.', 'new', 'high'),
(1, 'Aktualizacja regulaminu PDF', 'Proszę o podmianę pliku w stopce strony.', 'in_progress', 'medium'),
(2, 'Konfiguracja kopii zapasowych', 'Weryfikacja codziennego backupu bazy danych.', 'resolved', 'low');