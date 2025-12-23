DROP DATABASE IF EXISTS movie_booking;
CREATE DATABASE movie_booking;
USE movie_booking;

CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    seats INT NOT NULL,
    seat_numbers VARCHAR(255) DEFAULT '',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    booking_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);

INSERT INTO users (email, password, role) VALUES
('admin@123', '$2y$10$UuF9MDjrc1vkcN8hg58NoeM/HUdtV2VmVDq6xQ9x7mqxDsV8YD1QO', 'admin'),
('user@123', '$2y$10$kEo6GdhNMoH7tTWZOVcAAu7VtQpM0/vy/HIwbacqmXGm4TMyWdf5y', 'user'),
('nneehhaaggaauuttaamm@gmail.com', '$2y$10$POdYbL9WaUUMnm87xNq0juQ5yWE12BQhTpWYi/mvWWA.lBG8cPBnK', 'user');

ALTER TABLE bookings ADD COLUMN show_time VARCHAR(30) NOT NULL;

CREATE TABLE shows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    show_date DATE NOT NULL,
    show_time TIME NOT NULL,
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);


CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    show_id INT NOT NULL,
    seats INT NOT NULL,
    seat_numbers VARCHAR(255) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    booking_time DATETIME NOT NULL,
    FOREIGN KEY (show_id) REFERENCES shows(id)
);

ALTER TABLE movies ADD COLUMN show_date DATE;
ALTER TABLE movies ADD COLUMN show_time TIME;

CREATE TABLE shows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    show_date DATE NOT NULL,
    show_time TIME NOT NULL,
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);
