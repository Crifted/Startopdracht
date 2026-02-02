CREATE DATABASE IF NOT EXISTS startopdracht_takenplanner
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE startopdracht_takenplanner;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    status ENUM('open', 'in_progress', 'done') NOT NULL DEFAULT 'open',
    due_date DATE NOT NULL,
    category_id INT NOT NULL,
    CONSTRAINT fk_tasks_category FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO categories (name) VALUES
('School'),
('Werk'),
('Privé'),
('Sport');
