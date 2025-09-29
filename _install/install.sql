CREATE DATABASE IF NOT EXISTS mvc;
USE mvc;

CREATE TABLE IF NOT EXISTS blog (
                                    id INT AUTO_INCREMENT PRIMARY KEY,
                                    name VARCHAR(255) NOT NULL,
    text VARCHAR(255) NOT NULL,
    link VARCHAR(255)
    );

INSERT INTO blog (name, text, link) VALUES
                                           ('yilmaz', 'hallo', 'http://example.com'),
                                           ('hakan', 'word!', 'http://test.com');