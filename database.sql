CREATE DATABASE webstaurant;

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_name VARCHAR(100),
    item_name VARCHAR(100),
    price DECIMAL(10,2),
    image_url VARCHAR(255)
);

INSERT INTO menu_items (restaurant_name, item_name, price, image_url) VALUES
('Jollibee', 'Chickenjoy', 99.00, 'images/chickenjoy.jpg'),
('Jollibee', 'Jolly Spaghetti', 55.00, 'images/spaghetti.jpg'),
('Mang Inasal', 'Pecho Meal', 120.00, 'images/PM1.jpg');


