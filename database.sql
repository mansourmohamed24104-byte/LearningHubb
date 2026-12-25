CREATE DATABASE IF NOT EXISTS learninghub CHARACTER SET utf8mb4;
USE learninghub;

-- Subjects (Math, Science, ...)
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) UNIQUE NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Lessons
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255),
  category_id INT NOT NULL,
  views INT DEFAULT 0,
  status ENUM('draft','published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Student questions / comments
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  comment TEXT NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO categories (name, description) VALUES
('Mathematics', 'Numbers, algebra and geometry'),
('Science', 'Physics, chemistry and biology'),
('Programming', 'HTML, PHP, MySQL and more');

INSERT INTO posts (title, content, category_id, status, views) VALUES
('Welcome to the Learning Hub', 'This is your first lesson. Browse the subjects and ask questions in the comments!', 3, 'published', 0),
('What is a Variable?', 'A variable is a name that stores a value.\nExample in PHP: $age = 15;', 3, 'published', 0);
