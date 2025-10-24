<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Include database connection
require_once "db_config.php";

// Get user's clothing items
$user_id = $_SESSION["user_id"];
$clothing_items = array();

$sql = "SELECT * FROM clothing_items WHERE user_id = ? ORDER BY category, created_at DESC";
if($stmt = $conn->prepare($sql)){
    $stmt->bind_param("i", $user_id);
    
    if($stmt->execute()){
        $result = $stmt->get_result();
        
        while($row = $result->fetch_assoc()){
            $clothing_items[] = $row;
        }
    }
    
    $stmt->close();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wardrobe - FitCheck 2GO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .wardrobe {
            padding-top: 100px;
            min-height: calc(100vh - 100px);
            background-color: #f8f9fa;
        }
        
        .wardrobe-header {
            background-color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .wardrobe-header h1 {
            margin-bottom: 0;
        }
        
        .wardrobe-filters {
            background-color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .filter-btn {
            background-color: #f1f1f1;
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .filter-btn:hover:not(.active) {
            background-color: #e0e0e0;
        }
        
        .wardrobe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .clothing-item {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
        }
        
        .clothing-item:hover {
            transform: translateY(-5px);
        }
        
        .clothing-image {
            height: 200px;
            background-color: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .clothing-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .clothing-details {
            padding: 20px;
        }
        
        .clothing-details h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }
        
        .clothing-category {
            display: inline-block;
            background-color: #f1f1f1;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }
        
        .clothing-color {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }
        
        .color-dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .clothing-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1><a href="dashboard.php">FitCheck<span>2GO</span></a></h1>
            </div>
            <div class="nav-links" id="navLinks">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="wardrobe.php" class="active">My Wardrobe</a></li>
                    <li><a href="recommend_outfits.php">Recommended Outfits</a></li>
                    
                </ul>
            </div>
            <div class="auth-buttons">
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Wardrobe Content -->
    <section class="wardrobe">
        <div class="container">
            <div class="wardrobe-header">
                <h1>My Wardrobe</h1>
                <a href="dashboard.php" class="btn btn-primary">Add New Item</a>
            </div>
            
            <div class="wardrobe-filters">
                <button class="filter-btn active" data-filter="all">All Items</button>
                <button class="filter-btn" data-filter="tops">Tops</button>
                <button class="filter-btn" data-filter="bottoms">Bottoms</button>
                <button class="filter-btn" data-filter="shoes">Shoes</button>
                <button class="filter-btn" data-filter="accessories">Accessories</button>
            </div>
            
            <?php if (empty($clothing_items)): ?>
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <h2>Your wardrobe is empty</h2>
                    <p>Start adding your clothing items to build your digital wardrobe.</p>
                    <a href="add_item.php" class="btn btn-primary">Add Your First Item</a>
                </div>
            <?php else: ?>
                <div class="wardrobe-grid">
                    <?php foreach ($clothing_items as $item): ?>
                        <div class="clothing-item" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                            <div class="clothing-image">
                                <?php if (!empty($item['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-tshirt" style="font-size: 3rem; color: #ddd;"></i>
                                <?php endif; ?>
                            </div>
                            <div class="clothing-details">
                                <span class="clothing-category"><?php echo ucfirst(htmlspecialchars($item['category'])); ?></span>
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <div class="clothing-color">
                                    <?php $color = (isset($item['color']) && $item['color'] !== '') ? htmlspecialchars($item['color']) : '#ccc'; ?>
                                    <span class="color-dot" style="background-color: <?php echo $color; ?>;"></span>
                                    <span><?php echo htmlspecialchars($item['color']); ?></span>
                                </div>
                                <div class="clothing-actions">
                                    <a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn btn-small">Edit</a>
                                    <a href="delete_item.php?id=<?php echo $item['id']; ?>" class="btn btn-small btn-outline" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
            <div class="footer-bottom">
                <p>&copy; 2025 FitCheck 2GO. All rights reserved.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                // Filter items
                document.querySelectorAll('.clothing-item').forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>