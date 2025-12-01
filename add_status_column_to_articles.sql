-- SQL to add 'status' column to 'articles' table

ALTER TABLE articles
ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'published';

-- This will add a new column 'status' with default value 'published' to all existing rows.
