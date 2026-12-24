-- ShopHonest database. Import this file in phpMyAdmin.
-- Importing it again deletes everything and starts fresh.
-- All products, sellers, prices and reviews are made up for the demo.

DROP DATABASE IF EXISTS shophonest;
CREATE DATABASE shophonest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shophonest;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user'
);

-- One row for each EXACT variant. A 128 GB phone and a 256 GB phone are two
-- different products here, so their prices can never be compared by mistake.
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  brand VARCHAR(80) NOT NULL,
  model VARCHAR(80) NOT NULL,
  variant VARCHAR(80) NOT NULL,
  category VARCHAR(80) NOT NULL,
  description VARCHAR(255) NOT NULL,
  image VARCHAR(100) NOT NULL,
  UNIQUE (brand, model, variant)
);

CREATE TABLE product_specs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  label VARCHAR(80) NOT NULL,
  value VARCHAR(150) NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE sellers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL
);

-- An offer means "this seller sells this product at this price".
-- It links products and sellers, which is a many-to-many relationship.
CREATE TABLE offers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  seller_id INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  UNIQUE (product_id, seller_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE CASCADE
);

CREATE TABLE price_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  offer_id INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  recorded_on DATE NOT NULL,
  FOREIGN KEY (offer_id) REFERENCES offers(id) ON DELETE CASCADE
);

-- suspicious_score comes from the Python model: 0 = no warning signs, 1 = strong
-- warning signs. NULL means the model has not scored the review.
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  offer_id INT NOT NULL,
  reviewer_name VARCHAR(100) NOT NULL,
  rating TINYINT NOT NULL,
  review_text TEXT NOT NULL,
  language ENUM('english', 'nepali') NOT NULL DEFAULT 'english',
  suspicious_score DECIMAL(5,4) NULL,
  is_hidden TINYINT NOT NULL DEFAULT 0,
  FOREIGN KEY (offer_id) REFERENCES offers(id) ON DELETE CASCADE
);

CREATE TABLE review_flags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  review_id INT NOT NULL,
  user_id INT NOT NULL,
  reason VARCHAR(100) NOT NULL,
  status ENUM('open', 'kept', 'hidden') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (review_id, user_id),
  FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE saved_products (
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  PRIMARY KEY (user_id, product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE saved_searches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  label VARCHAR(200) NOT NULL,
  query VARCHAR(500) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- Demo data

INSERT INTO products (id, name, brand, model, variant, category, description, image) VALUES
(1, 'Sangeet H20', 'Sangeet', 'SNG-H20', 'Black', 'Headphones', 'Wireless over-ear headphones', 'headphones.jpg'),
(2, 'Tato Steel Kettle', 'Tato', 'TK-17', '1.7 litre', 'Kitchen', 'Electric kettle with a steel body', 'kettle.jpg'),
(3, 'Daudi Runner 2', 'Daudi', 'DR-2', 'Cream, size 42', 'Shoes', 'Light running shoes', 'shoes.jpg'),
(4, 'Jhola Daypack', 'Jhola', 'JD-22', 'Rust, 22 litre', 'Bags', 'Canvas backpack for college or a day walk', 'bag.jpg'),
(5, 'Lamo N5', 'Lamo', 'N5', 'Green, 128 GB', 'Phones', '5G phone with a 6.1 inch screen', 'phone.jpg'),
(6, 'Lamo N5', 'Lamo', 'N5', 'Green, 256 GB', 'Phones', '5G phone with a 6.1 inch screen', 'phone.jpg');

INSERT INTO product_specs (product_id, label, value) VALUES
(1, 'Connection', 'Bluetooth 5.3 and 3.5 mm cable'),
(1, 'Battery', 'Up to 40 hours, as listed'),
(2, 'Power', '1500 W'),
(2, 'Safety', 'Switches off when the water boils'),
(3, 'Upper', 'Mesh'),
(3, 'Weight', '260 g each, as listed'),
(4, 'Material', 'Cotton canvas'),
(4, 'Laptop sleeve', 'Fits up to 14 inch'),
(5, 'Memory', '8 GB RAM, 128 GB storage'),
(5, 'Battery', '4500 mAh'),
(6, 'Memory', '8 GB RAM, 256 GB storage'),
(6, 'Battery', '4500 mAh');

INSERT INTO sellers (id, name) VALUES
(1, 'Suruchi Electronics'),
(2, 'Tinkune Gadgets'),
(3, 'Himchuli Audio'),
(4, 'Naya Bazaar Mobile'),
(5, 'Patan Home Store'),
(6, 'Lakeside Outdoor');

INSERT INTO offers (id, product_id, seller_id, price) VALUES
(1, 1, 1, 4650), (2, 1, 2, 4990), (3, 1, 3, 4290), (4, 1, 4, 4150),
(5, 2, 5, 2450), (6, 2, 1, 2290), (7, 2, 4, 2190),
(8, 3, 6, 5400), (9, 3, 5, 5150),
(10, 4, 6, 3200), (11, 4, 5, 3450),
(12, 5, 1, 32500), (13, 5, 2, 31900), (14, 5, 4, 30999),
(15, 6, 1, 36900), (16, 6, 2, 37500);

INSERT INTO price_history (offer_id, price, recorded_on) VALUES
(1, 4990, '2026-07-01'), (1, 4950, '2026-08-01'), (1, 4800, '2026-09-01'), (1, 4390, '2026-10-01'), (1, 4700, '2026-11-01'), (1, 4650, '2026-12-01'),
(2, 5200, '2026-07-01'), (2, 5200, '2026-08-01'), (2, 5100, '2026-09-01'), (2, 4790, '2026-10-01'), (2, 5050, '2026-11-01'), (2, 4990, '2026-12-01'),
(3, 4800, '2026-07-01'), (3, 4750, '2026-08-01'), (3, 4550, '2026-09-01'), (3, 4090, '2026-10-01'), (3, 4450, '2026-11-01'), (3, 4290, '2026-12-01'),
(4, 4900, '2026-07-01'), (4, 4850, '2026-08-01'), (4, 4400, '2026-09-01'), (4, 3990, '2026-10-01'), (4, 4500, '2026-11-01'), (4, 4150, '2026-12-01'),
(5, 2600, '2026-09-01'), (5, 2400, '2026-10-01'), (5, 2500, '2026-11-01'), (5, 2450, '2026-12-01'),
(6, 2500, '2026-09-01'), (6, 2250, '2026-10-01'), (6, 2350, '2026-11-01'), (6, 2290, '2026-12-01'),
(7, 2450, '2026-09-01'), (7, 2090, '2026-10-01'), (7, 2300, '2026-11-01'), (7, 2190, '2026-12-01'),
(8, 5900, '2026-09-01'), (8, 5200, '2026-10-01'), (8, 5600, '2026-11-01'), (8, 5400, '2026-12-01'),
(9, 5800, '2026-09-01'), (9, 5300, '2026-10-01'), (9, 5450, '2026-11-01'), (9, 5150, '2026-12-01'),
(10, 3500, '2026-09-01'), (10, 3100, '2026-10-01'), (10, 3300, '2026-11-01'), (10, 3200, '2026-12-01'),
(11, 3600, '2026-09-01'), (11, 3250, '2026-10-01'), (11, 3500, '2026-11-01'), (11, 3450, '2026-12-01'),
(12, 34900, '2026-09-01'), (12, 32000, '2026-10-01'), (12, 33000, '2026-11-01'), (12, 32500, '2026-12-01'),
(13, 34500, '2026-09-01'), (13, 31500, '2026-10-01'), (13, 32500, '2026-11-01'), (13, 31900, '2026-12-01'),
(14, 33900, '2026-09-01'), (14, 30500, '2026-10-01'), (14, 31500, '2026-11-01'), (14, 30999, '2026-12-01'),
(15, 39500, '2026-09-01'), (15, 36500, '2026-10-01'), (15, 37500, '2026-11-01'), (15, 36900, '2026-12-01'),
(16, 39900, '2026-09-01'), (16, 37000, '2026-10-01'), (16, 37900, '2026-11-01'), (16, 37500, '2026-12-01');

INSERT INTO reviews (offer_id, reviewer_name, rating, review_text) VALUES
(4, 'Rabin K.', 5, 'Best product best quality best seller. Must buy must buy. Best product.'),
(3, 'Prakriti T.', 4, 'Lasts me about four days of bus rides. The ear pads do get warm by the afternoon.'),
(2, 'Anita G.', 3, 'Came a day late but packed well. Still getting used to the buttons.'),
(1, 'Dipesh L.', 5, 'Seller gave a proper bill and one year warranty card. The case is not included.'),
(1, 'Sarita B.', 4, 'Noise cancelling removes the fan sound in my room but not people talking.'),
(1, 'Nabin R.', 5, 'I use the cable with my old laptop and it works without charging the battery.'),
(1, 'Kritika S.', 4, 'Comfortable for two hours, after that the headband presses a little.'),
(1, 'Milan P.', 5, 'Replaced a pair with a loose hinge within a week. Sound is the same on both.'),
(2, 'Bikash T.', 5, 'Great sound, love it. Great price and great quality.'),
(2, 'Rojina M.', 4, 'Bass is a bit heavy for me, so I changed it in the phone settings.'),
(2, 'Online Buyer', 5, 'Amazing product! Works great, highly recommend to everyone.'),
(2, 'Kabita N.', 4, 'Folds flat and fits in my college bag. The black surface shows fingerprints.'),
(3, 'Suman A.', 5, 'Paired with my phone and laptop at the same time after reading the manual.'),
(3, 'Ritu G.', 4, 'The mic picks up traffic when I call from outside, but it is clear indoors.'),
(3, 'Aayush K.', 5, 'Charging from empty took about two hours and the light turns green when full.'),
(3, 'Manoj D.', 4, 'The box had a small dent. The headphones and the cable inside were fine.'),
(4, 'Happy Customer', 5, 'Best product ever! Great quality, great price. Love it so much!'),
(4, 'Shopper 21', 5, 'Amazing amazing product. Works great. Five stars. Highly recommend.'),
(4, 'Good Buyer', 5, 'Perfect! Great value, great seller. Will buy again. Love love love it.'),
(4, 'Isha P.', 3, 'Cheapest I found, but the left side crackles when the cable is plugged in.'),
(5, 'Gita M.', 4, 'Boils a full kettle in about six minutes. The lid is stiff to open.'),
(5, 'Hari S.', 4, 'The handle stays cool, but the steel body gets very hot.'),
(6, 'Pooja R.', 4, 'Good for tea for four people. The cord is shorter than I expected.'),
(6, 'Ramesh B.', 5, 'Switches itself off every time so far, after three months of daily use.'),
(7, 'Kitchen Fan', 5, 'Great product! Love it! Best kettle ever, highly recommend to everyone.'),
(7, 'Sunita T.', 3, 'Water marks appeared inside after two weeks. Lemon removes them.'),
(8, 'Bishal G.', 4, 'I run on the ring road each morning and the sole has little wear after a month.'),
(8, 'Asmita K.', 5, 'True to size for me. The cream colour gets dirty quickly in the rain.'),
(9, 'Roshan T.', 4, 'Light and soft, but narrow at the front. I would try them on first.'),
(9, 'Deepa L.', 4, 'The laces are too long. Otherwise comfortable for walking to work.'),
(10, 'Sagar N.', 5, 'My 14 inch laptop fits with two books and a water bottle.'),
(10, 'Nisha A.', 4, 'The canvas is thick, but it is not waterproof, so carry a rain cover.'),
(11, 'Kiran M.', 4, 'The front pocket is deep enough for a charger. One zip was stiff at first.'),
(11, 'Puja D.', 4, 'The rust colour is slightly darker than the photo.'),
(12, 'Prakash J.', 4, 'The camera is good in daylight. Night photos are grainy.'),
(12, 'Sneha R.', 5, 'Battery lasts a full day with maps and social media.'),
(13, 'Ujjwal P.', 4, 'It gets warm when I play games for more than thirty minutes.'),
(13, 'Barsha T.', 4, 'The fingerprint sensor fails when my hands are wet.'),
(14, 'Mobile Lover', 5, 'Great phone! Love it so much. Best purchase ever, highly recommend.'),
(14, 'Customer A', 5, 'Amazing product. Works great. Great value. Must buy now.'),
(14, 'Gopal S.', 3, 'The phone was sealed, but it took five days to arrive.'),
(15, 'Anil K.', 4, '256 GB is worth it if you record a lot of video.'),
(15, 'Shristi M.', 5, 'The seller moved my old photos to the new phone before I left the shop.'),
(16, 'Saroj B.', 4, 'The speaker is loud enough for videos, but unclear at full volume.');

INSERT INTO reviews (offer_id, reviewer_name, rating, review_text, language) VALUES
(1, 'Sujan M.', 4, 'Sound ramro cha, tara mic ali weak cha. Call garda awaz sano aaucha.', 'nepali'),
(8, 'Maya C.', 4, 'Jutta halka cha, tara barsa ma chiplo huncha.', 'nepali');
