CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NOT NULL,
    address VARCHAR(255) NOT NULL,
    address_detail VARCHAR(255),
    tell_prefix VARCHAR(5),
    tell1 VARCHAR(10),
    tell2 VARCHAR(10),
    phone_prefix VARCHAR(5),
    phone1 VARCHAR(10),
    phone2 VARCHAR(10),
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);