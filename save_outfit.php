<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

// Check if required parameters are provided
if (!isset($_POST['top_id']) || !isset($_POST['bottom_id']) || !isset($_POST['shoes_id']) || !isset($_POST['style'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required parameters']);
    exit;
}

// Get parameters
$user_id = $_SESSION['user_id'];
$top_id = $_POST['top_id'];
$bottom_id = $_POST['bottom_id'];
$shoes_id = $_POST['shoes_id'];
$style = $_POST['style'];
$created_at = date('Y-m-d H:i:s');

// Connect to database
require_once 'db_config.php';
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Verify that the clothing items belong to the user
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM clothing_items WHERE id IN (?, ?, ?) AND user_id = ?");
$stmt->bind_param("iiii", $top_id, $bottom_id, $shoes_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['count'] != 3) {
    echo json_encode(['success' => false, 'error' => 'Invalid clothing items']);
    exit;
}

// Check if the outfit already exists
$stmt = $conn->prepare("SELECT id FROM saved_outfits WHERE user_id = ? AND top_id = ? AND bottom_id = ? AND shoes_id = ?");
$stmt->bind_param("iiii", $user_id, $top_id, $bottom_id, $shoes_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Outfit already exists, update the style
    $row = $result->fetch_assoc();
    $outfit_id = $row['id'];
    
    $stmt = $conn->prepare("UPDATE saved_outfits SET style = ?, updated_at = ? WHERE id = ?");
$stmt->bind_param("ssi", $style, $created_at, $outfit_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Outfit updated successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update outfit']);
    }
} else {
    // Create new outfit
    $stmt = $conn->prepare("INSERT INTO saved_outfits (user_id, top_id, bottom_id, shoes_id, style, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiss", $user_id, $top_id, $bottom_id, $shoes_id, $style, $created_at);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Outfit saved successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save outfit']);
    }
}

$stmt->close();
$conn->close();
?>