<?php
require_once 'check_session.php';
require_once 'db_config.php';

// Get user's wardrobe count
$user_id = $_SESSION['user_id'];
$wardrobe_query = "SELECT COUNT(*) as item_count FROM clothing_items WHERE user_id = ?";
$stmt = $conn->prepare($wardrobe_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wardrobe_result = $stmt->get_result();
$wardrobe_count = $wardrobe_result->fetch_assoc()['item_count'];

// Get user's outfit count
$outfit_query = "SELECT COUNT(*) as outfit_count FROM outfits WHERE user_id = ?";
$stmt = $conn->prepare($outfit_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$outfit_result = $stmt->get_result();
$outfit_count = $outfit_result->fetch_assoc()['outfit_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FitCheck 2GO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .dashboard {
            padding-top: 100px;
            min-height: calc(100vh - 100px);
            background-color: #f8f9fa;
        }
        
        .dashboard-header {
            background-color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }
        
        .dashboard-header h1 {
            margin-bottom: 10px;
        }
        
        .dashboard-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .dashboard-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            transition: var(--transition);
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .dashboard-card h2 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .dashboard-card h2 i {
            color: var(--primary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            color: var(--gray-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        .action-btn {
            margin-top: 20px;
        }

    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1><a href="">FitCheck<span>2GO</span></a></h1>
            </div>
            <div class="nav-links" id="navLinks">
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="wardrobe.php">My Wardrobe</a></li>
                    <li><a href="recommend_outfits.php">Recommend Outfits</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <section class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Welcome to Your Dashboard, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
                <p>Manage your wardrobe and create stylish outfits with ease.</p>
            </div>
            
            <div class="dashboard-content">
                <div class="dashboard-card">
                    <h2><i class="fas fa-tshirt"></i> My Wardrobe</h2>
                    <?php if ($wardrobe_count > 0): ?>
                        <div style="text-align: center; padding: 20px;">
                            <i class="fas fa-tshirt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                            <h3><?php echo $wardrobe_count; ?> Items</h3>
                            <p>You have <?php echo $wardrobe_count; ?> clothing items in your wardrobe.</p>
                            <a href="wardrobe.php" class="btn btn-primary action-btn">View Wardrobe</a>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>You haven't added any clothing items yet.</p>
                            <a href="wardrobe.php" class="btn btn-primary action-btn">Add Your First Item</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="dashboard-card">
                    <h2><i class="fas fa-magic"></i> My Outfits</h2>
                    <?php if ($outfit_count > 0): ?>
                        <div style="text-align: center; padding: 20px;">
                            <i class="fas fa-magic" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                            <h3><?php echo $outfit_count; ?> Outfits</h3>
                            <p>You have created <?php echo $outfit_count; ?> stylish outfits.</p>
                            <a href="recommend_outfits.php" class="btn btn-primary action-btn">View Outfits</a>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-tshirt"></i>
                            <p>You haven't created any outfits yet.</p>
                            <a href="recommend_outfits.php" class="btn btn-primary action-btn">Create Your First Outfit</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="dashboard-card">
                    <h2><i class="fas fa-star"></i> Quick Actions</h2>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <a href="wardrobe.php" class="btn btn-primary" style="text-decoration: none;">
                            <i class="fas fa-plus"></i> Add Clothing Item
                        </a>
                        <a href="recommend_outfits.php" class="btn btn-outline" style="text-decoration: none;">
                            <i class="fas fa-magic"></i> Get Outfit Recommendations
                        </a>
                    </div>
                </div>
            </div>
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
</body>
</html>