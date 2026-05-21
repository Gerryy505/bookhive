-- BookHive Database Setup
-- Import this file via phpMyAdmin or: mysql -u root bookhive < database.sql

CREATE DATABASE IF NOT EXISTS bookhive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookhive;

-- Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    color VARCHAR(7) DEFAULT '#2d6a4f',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category_id INT,
    cover_image VARCHAR(500),
    description TEXT,
    year INT,
    pages INT,
    rating DECIMAL(3,2) DEFAULT 0,
    rating_count INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Book Chapters
CREATE TABLE IF NOT EXISTS chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    chapter_number INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    word_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(500),
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reading Progress
CREATE TABLE IF NOT EXISTS reading_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    chapter_id INT,
    progress_percent INT DEFAULT 0,
    last_read TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_book (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Favorites
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Admin users
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@bookhive.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- password: password

-- Sample Categories
INSERT INTO categories (name, slug, description, color) VALUES
('Fantasy', 'fantasy', 'Books set in magical worlds and realms', '#2d6a4f'),
('Self-Help', 'self-help', 'Books for personal development', '#e76f51'),
('Fiction', 'fiction', 'Fictional stories and novels', '#457b9d'),
('Classic', 'classic', 'Timeless classic literature', '#6b4226'),
('Science', 'science', 'Scientific topics and discoveries', '#7209b7');

-- Sample Books
INSERT INTO books (title, author, category_id, cover_image, description, year, pages, rating, rating_count, is_featured) VALUES
('The Midnight Library', 'Matt Haig', 1, 'https://covers.openlibrary.org/b/id/10909258-L.jpg', 'Between life and death there is a library, and within that library, the shelves go on forever. Every book provides a chance to try another life you could have lived. To see how things would be if you had made other choices...', 2020, 304, 4.6, 12345, 1),
('Atomic Habits', 'James Clear', 2, 'https://covers.openlibrary.org/b/id/10696213-L.jpg', 'No matter your goals, Atomic Habits offers a proven framework for improving every day. James Clear reveals practical strategies that will teach you exactly how to form good habits, break bad ones...', 2018, 320, 4.8, 98765, 1),
('The Alchemist', 'Paulo Coelho', 3, 'https://covers.openlibrary.org/b/id/8739161-L.jpg', 'Paulo Coelho\''s masterpiece tells the mystical story of Santiago, an Andalusian shepherd boy who yearns to travel in search of a worldly treasure...', 1988, 197, 4.5, 54321, 1),
('1984', 'George Orwell', 4, 'https://covers.openlibrary.org/b/id/8575708-L.jpg', 'Among the seminal texts of the 20th century, Nineteen Eighty-Four is a rare work that grows more haunting as its futuristic purgatory becomes more real...', 1949, 328, 4.7, 87654, 0);

-- Sample Chapters for The Midnight Library
INSERT INTO chapters (book_id, chapter_number, title, content, word_count) VALUES
(1, 1, 'The String Section', 'Nineteen years before she decided to die, Nora Seed sat in the warmth of the string section of the Bedfordshire Youth Orchestra, cradling her violin under her chin.\n\nShe was eleven years old. The musicians were about to play Beethoven\'s Fifth Symphony, but right now they were tuning. A chaos of notes. Nora closed her eyes and just breathed it in, this beautiful noise. Then, gradually, the different instruments found each other and the chaos became unison, and the sound became something whole.\n\nShe opened her eyes and turned to smile at her friend Izzy, who was two seats away, playing the cello. Izzy smiled back, her red hair pinned back, her bowing arm steady.\n\nYears later, if Nora had been asked to locate the moment where her life began to go wrong, she might have chosen this one. But that would be false. The beginning of an ending is not the same as an ending itself.', 150),
(1, 2, 'The Midnight Library', 'The library was not what she had expected.\n\nShe had expected something like her school library, with its musty smell and wooden floors and shelves that looked slightly haunted. But this place was vast and clean and lit by something that wasn\'t quite electric light. The walls were lined with books, stretching upward into an infinite green darkness above.\n\nShe was in a large open space, and the ceiling was so high she couldn\'t see it. The architecture seemed to shift and change as she looked at different parts of it. There were books everywhere - on shelves, on tables, in piles on the floor. The books were all the same shade of green as the walls.\n\n"Welcome, Nora," said a voice.\n\nNora turned around. Standing behind a desk was a woman who looked a little like her old school librarian, Mrs Elm. Except she couldn\'t be Mrs Elm, because Mrs Elm had been an old woman with grey hair, and this woman was ageless, somehow. She had an indeterminate quality about her. She was tall and wore a dark green cardigan. She was familiar and yet unfamiliar at the same time.', 200);
