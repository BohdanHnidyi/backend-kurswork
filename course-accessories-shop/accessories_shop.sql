DROP DATABASE IF EXISTS accessories_shop;
CREATE DATABASE accessories_shop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE accessories_shop;

-- ---------- users ----------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (name, email, password, role) VALUES
('Адмін', 'admin@gmail.com', '123', 'admin'),
('Тест Клієнт', 'client@gmail.com', '123', 'user'),
('Марія Іванова', 'maria@gmail.com', '123', 'user'),
('Олексій Петренко', 'oleksiy@gmail.com', '123', 'user');

-- ---------- categories ----------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name) VALUES
('Годинники'), ('Сумки'), ('Окуляри'), ('Браслети');

-- ---------- products ----------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    short_description VARCHAR(255),
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(255),
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (category_id, name, short_description, description, price, image, stock) VALUES
-- Годинники
(1, 'Класичний наручний годинник', 'Елегантний годинник', 'Металева оправа, шкіряний ремінець, кварцовий механізм.', 3200.00, 'watch1.jpg', 8),
(1, 'Спортивний годинник', 'Для активних людей', 'Водозахист, міцний корпус, секундомір.', 2800.00, 'watch2.jpg', 12),
(1, 'Смарт-годинник', 'Сучасний стиль', 'Підтримка Bluetooth, крокомір, моніторинг пульсу.', 6400.00, 'watch3.jpg', 10),
(1, 'Годинник з металевим браслетом', 'Строгий дизайн', 'Надійний корпус, класична стрілкова індикація.', 4100.00, 'watch4.jpg', 6),
(1, 'Годинник з дерев’яним корпусом', 'Натуральні матеріали', 'Еко-дизайн, кварцовий механізм, легка вага.', 3500.00, 'watch5.jpg', 5),

-- Сумки
(2, 'Міський рюкзак', 'Зручний для щодня', 'Водовідштовхувальна тканина, багато відділень.', 1500.00, 'bag1.jpg', 14),
(2, 'Жіноча сумка-тоут', 'Містка і стильна', 'Велике відділення, всередині кишені для дрібниць.', 2300.00, 'bag2.jpg', 7),
(2, 'Сумка через плече', 'Компактна модель', 'Регульований ремінець, блискавка, передня кишеня.', 1200.00, 'bag3.jpg', 9),
(2, 'Шкіряний портфель', 'Діловий стиль', 'Жорстка форма, підходить для документів та ноутбука.', 5400.00, 'bag4.jpg', 3),
(2, 'Міні-сумка', 'Для найнеобхіднішого', 'Компактна, легка, зручно носити з собою.', 950.00, 'bag5.jpg', 18),

-- Окуляри
(3, 'Сонцезахисні окуляри класика', 'Легкі та практичні', 'Полікарбонатні лінзи, захист від UV.', 1800.00, 'glasses1.jpg', 15),
(3, 'Окуляри з круглими лінзами', 'Ретро стиль', 'Металева оправа, комфортні дужки.', 2000.00, 'glasses2.jpg', 11),
(3, 'Поляризовані окуляри', 'Захист від відблисків', 'Чітке зображення, антиблікове покриття.', 2700.00, 'glasses3.jpg', 10),
(3, 'Окуляри у спортивному стилі', 'Для активного відпочинку', 'Міцна оправа, захист від сонця.', 2400.00, 'glasses4.jpg', 8),
(3, 'Окуляри з дзеркальними лінзами', 'Модний аксесуар', 'Яскраве дзеркальне покриття, UV 400.', 2200.00, 'glasses5.jpg', 6),

-- Браслети
(4, 'Срібний браслет', 'Мінімалістичний дизайн', 'Тонкий, витончений, підходить для щоденного носіння.', 2600.00, 'bracelet1.jpg', 10),
(4, 'Браслет зі шкіри', 'Стильний аксесуар', 'Застібка з нержавіючої сталі, натуральна шкіра.', 1200.00, 'bracelet2.jpg', 14),
(4, 'Браслет-ланцюжок', 'Модний тренд', 'Металевий дизайн, регульована довжина.', 1500.00, 'bracelet3.jpg', 9),
(4, 'Браслет з каміння', 'Ручна робота', 'Натуральні камені, міцна резинка.', 1100.00, 'bracelet4.jpg', 13),
(4, 'Тканинний браслет', 'Кежуал стиль', 'Регульований розмір, легкий і зручний.', 800.00, 'bracelet5.jpg', 20);

-- ---------- cart ----------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY ux_user_product (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cart (user_id, product_id, quantity) VALUES
(2, 1, 1),
(2, 6, 2),
(3, 3, 1),
(3, 12, 1);

-- ---------- orders ----------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status VARCHAR(50) NOT NULL DEFAULT 'Нове',
    shipping_address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO orders (user_id, total, status, shipping_address) VALUES
(2, 3000.00, 'Нове', 'м. Київ, вул. Хрещатик, 10'),
(3, 2700.00, 'В обробці', 'м. Львів, вул. Січових Стрільців, 5');

-- ---------- order_items ----------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 3200.00),
(1, 5, 1, 3500.00),
(2, 3, 1, 6400.00);
