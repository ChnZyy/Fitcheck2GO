<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

require_once "db_config.php";

$user_id = $_SESSION["user_id"];

// Get user's clothing items
$categories = ['tops', 'bottoms', 'shoes', 'accessories'];
$items = ['tops' => [], 'bottoms' => [], 'shoes' => [], 'accessories' => []];

$sql = "SELECT id, name, category, color, image_path FROM clothing_items WHERE user_id = ? AND category = ?";
$stmt = $conn->prepare($sql);
foreach ($categories as $cat) {
    $stmt->bind_param("is", $user_id, $cat);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $items[$cat][] = $row;
    }
}
$stmt->close();

// Check if we have enough items for recommendations
$hasEnoughItems = !empty($items['tops']) && !empty($items['bottoms']) && !empty($items['shoes']);

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wardrobe Debug</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .category { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .item { margin: 5px 0; padding: 5px; background: #f9f9f9; }
        .status { padding: 10px; margin: 10px 0; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>Wardrobe Debug for User ID: <?php echo $user_id; ?></h1>
    
    <div class="status <?php echo $hasEnoughItems ? 'success' : 'error'; ?>">
        <strong>Has Enough Items:</strong> <?php echo $hasEnoughItems ? 'YES' : 'NO'; ?>
        <br>
        <small>Need at least 1 top, 1 bottom, and 1 pair of shoes</small>
    </div>

    <?php foreach ($categories as $cat): ?>
        <div class="category">
            <h3><?php echo ucfirst($cat); ?> (<?php echo count($items[$cat]); ?> items)</h3>
            <?php if (empty($items[$cat])): ?>
                <p><em>No items in this category</em></p>
            <?php else: ?>
                <?php foreach ($items[$cat] as $item): ?>
                    <div class="item">
                        <strong>ID:</strong> <?php echo $item['id']; ?> | 
                        <strong>Name:</strong> <?php echo htmlspecialchars($item['name']); ?> | 
                        <strong>Color:</strong> <?php echo htmlspecialchars($item['color']); ?> | 
                        <strong>Image:</strong> <?php echo htmlspecialchars($item['image_path']); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <p><a href="recommend_outfits.php">← Back to Recommendations</a></p>
    <p><a href="wardrobe.php">Go to Wardrobe</a></p>
    <p><a href="dashboard.php">Go to Dashboard</a></p>
</body>
</html>