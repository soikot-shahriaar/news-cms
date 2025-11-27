-- News CMS Database Setup
-- Run this script to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS news_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE news_cms;

-- Create admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Create news_articles table
CREATE TABLE IF NOT EXISTS news_articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    summary TEXT,
    image_path VARCHAR(255),
    author_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at TIMESTAMP NULL,
    FOREIGN KEY (author_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_published_at (published_at),
    INDEX idx_author_id (author_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Insert default admin user
-- Password: admin123 (hashed using PHP password_hash())
INSERT INTO admins (username, email, password_hash) VALUES 
('admin', 'admin@newscms.com', '$2y$10$5ezhvd.SzWcc6P7Nb7HBoOOUMhWfVJqdm2uvV/FCvUFj6U76FTtre');

-- Insert sample news articles
INSERT INTO news_articles (title, content, summary, author_id, status, published_at) VALUES 
(
    'Welcome to Our News Platform',
    'This is the first article on our new news platform. We are excited to bring you the latest updates and stories from around the world. Our team of dedicated journalists and editors work tirelessly to ensure you receive accurate, timely, and engaging content.

Our platform features a clean, modern design that works seamlessly across all devices. Whether you are reading on your desktop, tablet, or smartphone, you will have an optimal viewing experience.

We encourage you to explore our articles, share them with your friends and family, and engage with our content. Your feedback is valuable to us as we continue to improve and expand our offerings.

Thank you for visiting our news platform. We look forward to serving you with quality journalism and keeping you informed about the world around you.',
    'Welcome to our new news platform featuring the latest updates and stories from around the world.',
    1,
    'published',
    NOW()
),
(
    'Technology Trends in 2024',
    'The technology landscape continues to evolve at a rapid pace in 2024. From artificial intelligence breakthroughs to sustainable tech solutions, this year has been marked by significant innovations that are reshaping how we live and work.

Artificial Intelligence has reached new heights with more sophisticated language models and AI-powered applications becoming mainstream. Companies across industries are integrating AI to improve efficiency, enhance customer experiences, and drive innovation.

Sustainable technology has also gained tremendous momentum. Green energy solutions, electric vehicles, and eco-friendly manufacturing processes are no longer just trends but necessities for a sustainable future.

The rise of remote work technologies has continued to transform the workplace. Cloud computing, collaboration tools, and virtual reality meeting spaces have become essential components of modern business operations.

Cybersecurity remains a top priority as digital threats become more sophisticated. Organizations are investing heavily in advanced security measures to protect sensitive data and maintain customer trust.',
    'Exploring the major technology trends shaping 2024, from AI breakthroughs to sustainable tech solutions.',
    1,
    'published',
    DATE_SUB(NOW(), INTERVAL 2 DAY)
),
(
    'Health and Wellness Tips for Busy Professionals',
    'In today''s fast-paced work environment, maintaining good health and wellness can be challenging for busy professionals. However, with the right strategies and mindset, it is possible to prioritize your well-being while excelling in your career.

Start your day with a healthy routine. Wake up 30 minutes earlier to incorporate light exercise, meditation, or a nutritious breakfast. This sets a positive tone for the entire day and provides energy for the challenges ahead.

Stay hydrated throughout the day. Keep a water bottle at your desk and aim to drink at least 8 glasses of water daily. Proper hydration improves concentration, reduces fatigue, and supports overall health.

Take regular breaks from your computer screen. Follow the 20-20-20 rule: every 20 minutes, look at something 20 feet away for at least 20 seconds. This helps reduce eye strain and mental fatigue.

Incorporate movement into your workday. Take the stairs instead of the elevator, walk during phone calls, or do desk exercises. Even small amounts of physical activity can make a significant difference.

Prioritize sleep quality. Aim for 7-9 hours of sleep per night and establish a consistent bedtime routine. Good sleep is essential for cognitive function, emotional well-being, and physical health.',
    'Essential health and wellness tips for busy professionals to maintain well-being while excelling in their careers.',
    1,
    'published',
    DATE_SUB(NOW(), INTERVAL 5 DAY)
),
(
    'Draft Article: Upcoming Events',
    'This is a draft article about upcoming events in our community. It will be published once all the details are confirmed and the content is finalized.

We are planning several exciting events for the coming months, including workshops, seminars, and community gatherings. Stay tuned for more information as we finalize the details.',
    'Information about upcoming community events and activities.',
    1,
    'draft',
    NULL
);

-- Create a view for published articles with author information
CREATE VIEW published_articles AS
SELECT 
    na.id,
    na.title,
    na.content,
    na.summary,
    na.image_path,
    na.published_at,
    na.created_at,
    na.updated_at,
    a.username as author_name,
    a.email as author_email
FROM news_articles na
JOIN admins a ON na.author_id = a.id
WHERE na.status = 'published'
ORDER BY na.published_at DESC;

-- Show tables created
SHOW TABLES;

