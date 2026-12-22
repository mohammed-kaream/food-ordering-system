-- Demo data. The password of both staff accounts is: demo12345
INSERT INTO restaurants (id, name, description) VALUES
 (1, 'Al-Bahar Grill', 'Shawarma, grilled chicken and fresh salads'),
 (2, 'Pizza Corner', 'Pizza and pastries from the oven');

INSERT INTO users (full_name, email, phone, password_hash, role, restaurant_id) VALUES
 ('Grill Staff', 'grill@example.com', '0590000001', '$2y$10$GwV.HP/cbR76XQJktKljPuqOnEePedJi/h6Zzn9l2KeKmfh8cAs1W', 'staff', 1),
 ('Pizza Staff', 'pizza@example.com', '0590000002', '$2y$10$GwV.HP/cbR76XQJktKljPuqOnEePedJi/h6Zzn9l2KeKmfh8cAs1W', 'staff', 2);

INSERT INTO menu_items (restaurant_id, name, description, price, available) VALUES
 (1, 'Chicken Shawarma', 'With garlic sauce and pickles', 12, 1),
 (1, 'Grilled Chicken Meal', 'Half chicken with rice', 28, 1),
 (1, 'Kebab Plate', 'Four pieces with bread', 25, 1),
 (1, 'Green Salad', 'Tomato, cucumber and lemon', 7.5, 1),
 (1, 'Lentil Soup', 'Served hot', 6, 0),
 (2, 'Margherita Pizza', 'Tomato sauce and cheese', 22, 1),
 (2, 'Vegetable Pizza', 'Pepper, olives and mushroom', 26, 1),
 (2, 'Cheese Manakish', 'Baked fresh', 5, 1),
 (2, 'Orange Juice', 'Fresh', 8, 1);
