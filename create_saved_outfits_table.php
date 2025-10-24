<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'wardrobe_wizard');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create table
$sql = "CREATE TABLE IF NOT EXISTS saved_outfits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    top_id INT NOT NULL,
    bottom_id INT NOT NULL,
    shoes_id INT NOT NULL,
    style VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (top_id) REFERENCES clothing_items(id),
    FOREIGN KEY (bottom_id) REFERENCES clothing_items(id),
    FOREIGN KEY (shoes_id) REFERENCES clothing_items(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table saved_outfits created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>