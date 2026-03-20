-- Create and use the database
CREATE DATABASE IF NOT EXISTS kitchen_db;
USE kitchen_db;

-- =============================================
-- Table 1: users
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,       -- stores bcrypt hashed password
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table 2: recipes
-- =============================================
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    ingredients TEXT NOT NULL,
    steps TEXT NOT NULL,
    time VARCHAR(50) NOT NULL,
    difficulty VARCHAR(50) NOT NULL,
    image_url TEXT,
    user_id INT DEFAULT NULL,             -- NULL = default/system recipe
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- Table 3: messages (contact form submissions)
-- =============================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default recipes (no user_id = system recipes)
INSERT INTO recipes (name, ingredients, steps, time, difficulty, image_url) VALUES
('Spanish Omelette', 'Onion,Potato', 'Slice potatoes and onions,Fry them in olive oil,Add beaten eggs,Cook until golden', '15 min', 'Easy', 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d'),
('Garlic Tomato Pasta', 'Garlic,Tomato', 'Boil pasta,Saute garlic,Add tomato sauce,Mix pasta with sauce', '25 min', 'Medium', 'https://i.pinimg.com/736x/f6/8f/f4/f68ff44d5f58e8e8743375da6543fca9.jpg'),
('Veggie Curry', 'Potato,Curry powder', 'Cut vegetables,Cook with curry powder,Add water and simmer,Serve hot', '20 min', 'Easy', 'https://i.pinimg.com/1200x/db/bd/b4/dbbdb4b8a786f423e75f15e023b63819.jpg'),
('Shakshuka', 'Tomato,Onion', 'Cook onions,Add tomato sauce,Crack eggs into sauce,Cook until eggs set', '30 min', 'Medium', 'https://i.pinimg.com/1200x/94/a1/99/94a199d724da80151a71389355bb52c0.jpg'),
('Creamy Mac & Veggie Pasta', 'Carrot,Cheddar', 'Cook pasta and drain.,Mix in mashed veggies cheese and milk.,Stir on low heat until creamy.,Add more milk for smoother texture', '25 min', 'Easy', 'https://i.pinimg.com/1200x/5c/21/61/5c2161770d5032a8f65e6c3944ae636f.jpg'),
('Creamy Oats with Banana', 'Banana,Oats,Milk', 'Cook oats with milk until soft.,Stir in mashed banana and cinnamon.', '10 min', 'Easy', 'https://i.pinimg.com/736x/43/c8/97/43c8973b1ff425d3b72c4e0491953435.jpg'),
('Fish Curry', 'Fish,Curry powder,Onion', 'Marinate fish with spices,Cook onions until golden,Add curry powder and water,Add fish and simmer', '30 min', 'Medium', 'https://i.pinimg.com/736x/f6/e8/31/f6e8316a80c7e683ebf9aa2abba7f101.jpg'),
('Cheesy Potato Bake', 'Potato,Cheddar,Milk', 'Slice potatoes thinly,Layer with cheese and milk,Bake until golden,Let rest before serving', '45 min', 'Medium', 'https://i.pinimg.com/1200x/6b/91/68/6b9168eb8cb2f8ba78acebbf9abc3c45.jpg');
