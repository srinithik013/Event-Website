CREATE DATABASE IF NOT EXISTS infinity_bliss_events;

USE infinity_bliss_events;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert some sample data
INSERT INTO events (name, event_date, description) VALUES ('Summer Gala 2024', '2024-08-15', 'An exclusive evening of music and dining under the stars.');
INSERT INTO events (name, event_date, description) VALUES ('Tech Conference 2024', '2024-10-22', 'The biggest tech conference of the year, featuring industry leaders.');