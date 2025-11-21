-- Database: space_legends
-- Tables: categories, articles

CREATE DATABASE IF NOT EXISTS space_legends;
USE space_legends;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Articles table
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    introduction TEXT,
    content TEXT,
    image VARCHAR(255), -- Path to image file
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert sample categories
INSERT INTO categories (name) VALUES ('Stars'), ('Planets'), ('Galaxies');

-- Insert sample articles
INSERT INTO articles (title, introduction, content, image, category_id) VALUES
('The Sun: Our Star', 'The Sun is the star at the center of our solar system.', 'Detailed content about the Sun...', 'images/star.jpg', 1),
('Earth: Our Planet', 'Earth is the third planet from the Sun.', 'Detailed content about Earth...', 'images/planet.jpg', 2),
('Milky Way Galaxy', 'The Milky Way is our home galaxy.', 'Detailed content about Milky Way...', 'images/galaxy.jpg', 3);
