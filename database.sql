DROP DATABASE IF EXISTS car_dealership;
CREATE DATABASE car_dealership;
USE car_dealership;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, role) VALUES ('admin', '$2y$10$5ePblRnFbUg4P6x3o1RVkeLpADMOK/1vRmd5tA6OVVuE2UbCO3roG', 'admin');

CREATE TABLE listings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    make VARCHAR(255) NOT NULL,
    model VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    mileage INT NOT NULL,
    fuel VARCHAR(50) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO listings (make, model, year, price, mileage, fuel, description, image_url) VALUES 
('Honda', 'Civic', 2019, 22000.00, 20000, 'Gasoline', 'Sporty compact car, great condition.', 'https://7cars.bg/wp-content/uploads/2024/11/3-2.jpg'),
('Ford', 'Mustang', 2021, 35000.00, 5000, 'Gasoline', 'American muscle car, V8 engine.', 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=800&q=80'),
('Tesla', 'Model 3', 2022, 45000.00, 1000, 'Electric', 'Electric vehicle with autopilot features.', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=800&q=80'),
('Audi', 'A4', 2021, 38000.00, 12000, 'Gasoline', 'Premium sedan with advanced technology.', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=800&q=80'),
('Mercedes-Benz', 'C-Class', 2020, 42000.00, 18000, 'Gasoline', 'Elegant design and smooth ride.', 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80'),
('Chevrolet', 'Corvette', 2022, 65000.00, 2000, 'Gasoline', 'High-performance sports car.', 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=800&q=80'),
('Jeep', 'Wrangler', 2021, 32000.00, 10000, 'Gasoline', 'Off-road capable SUV.', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=800&q=80'),
('Subaru', 'Outback', 2020, 28000.00, 22000, 'Gasoline', 'Versatile wagon with AWD.', 'https://hips.hearstapps.com/hmg-prod/images/2020-subaru-outback-touring-2p5l-103-1578936312.jpg?crop=0.757xw:0.694xh;0.0472xw,0.306xh&resize=2048:*'),
('Lexus', 'RX', 2019, 36000.00, 28000, 'Hybrid', 'Luxury hybrid SUV with great reliability.', 'https://hips.hearstapps.com/hmg-prod/images/2018-lexus-rx-450h-001-a56163bb09d1cec1f3c741fa1013b9f23f536ee9-1552033053.jpg?crop=0.934xw:0.859xh;0.0513xw,0.141xh&resize=2048:*'),
('Mazda', 'CX-5', 2021, 26000.00, 14000, 'Gasoline', 'Stylish compact SUV with premium feel.', 'https://smartcdn.gprod.postmedia.digital/driving/wp-content/uploads/2021/05/2021-Mazda-CX-5-Kuro-Edition-8.jpg'),
('Volkswagen', 'Golf', 2020, 21000.00, 19000, 'Gasoline', 'Practical hatchback with fun driving dynamics.', 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=800&q=80'),
('BMW', '3 Series', 2022, 48000.00, 8000, 'Gasoline', 'Ultimate driving machine with sporty performance.', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=800&q=80');

CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    listing_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
);

CREATE TABLE user_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    listing_id INT NOT NULL,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_listing (user_id, listing_id)
);