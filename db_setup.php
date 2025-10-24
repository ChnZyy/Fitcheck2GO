<?php
// Include database configuration
require_once 'db_config.php';

// Create users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'moderator', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users) !== TRUE) {
    echo "Error creating users table: " . $conn->error;
}

// Create clothing_items table
$sql_clothing = "CREATE TABLE IF NOT EXISTS clothing_items (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    name VARCHAR(100) NOT NULL,
    category ENUM('tops', 'bottoms', 'shoes', 'accessories') NOT NULL,
    color VARCHAR(50) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_clothing) !== TRUE) {
    echo "Error creating clothing_items table: " . $conn->error;
}

// Create outfits table
$sql_outfits = "CREATE TABLE IF NOT EXISTS outfits (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql_outfits) !== TRUE) {
    echo "Error creating outfits table: " . $conn->error;
}

// Create outfit_items table (junction table for outfits and clothing_items)
$sql_outfit_items = "CREATE TABLE IF NOT EXISTS outfit_items (
    outfit_id INT(11) NOT NULL,
    clothing_item_id INT(11) NOT NULL,
    PRIMARY KEY (outfit_id, clothing_item_id),
    FOREIGN KEY (outfit_id) REFERENCES outfits(id) ON DELETE CASCADE,
    FOREIGN KEY (clothing_item_id) REFERENCES clothing_items(id) ON DELETE CASCADE
)";

if ($conn->query($sql_outfit_items) !== TRUE) {
    echo "Error creating outfit_items table: " . $conn->error;
}

echo "Database setup completed successfully!";

// Close connection
$conn->close();
?>