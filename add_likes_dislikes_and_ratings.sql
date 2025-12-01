-- Add likes and dislikes columns to comments table
ALTER TABLE comments
ADD COLUMN likes INT NOT NULL DEFAULT 0,
ADD COLUMN dislikes INT NOT NULL DEFAULT 0;

-- Add average_rating column to articles table
ALTER TABLE articles
ADD COLUMN average_rating DECIMAL(3,2) NOT NULL DEFAULT 0;

-- Create article_ratings table for user ratings
CREATE TABLE IF NOT EXISTS article_ratings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  article_id INT NOT NULL,
  user_identifier VARCHAR(100),
  rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(article_id, user_identifier),
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);
