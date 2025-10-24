<?php
session_start();

// Check if the user is logged in, if not then redirect to login page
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

// Close connection
$conn->close();

function isNeutral($color) {
    $neutrals = ['black','white','gray','grey','navy','beige','brown'];
    return in_array(strtolower($color), $neutrals);
}

function colorGroup($color) {
    $c = strtolower($color);
    if (isNeutral($c)) return 'neutral';
    $warm = ['red','orange','yellow','pink'];
    $cool = ['blue','green','purple','teal'];
    if (in_array($c, $warm)) return 'warm';
    if (in_array($c, $cool)) return 'cool';
    return 'neutral'; // fallback
}

function colorsAnalogousOrComplementary($a, $b) {
    $ga = colorGroup($a);
    $gb = colorGroup($b);
    if ($ga === 'neutral' || $gb === 'neutral') return true;
    // complementary: warm vs cool
    if (($ga === 'warm' && $gb === 'cool') || ($ga === 'cool' && $gb === 'warm')) return true;
    // analogous: same group
    if ($ga === $gb && $ga !== 'neutral') return true;
    return false;
}

function scoreOutfit($top, $bottom, $shoes, $occasion) {
    $score = 50;

    // Color harmony
    if (colorsAnalogousOrComplementary($top['color'], $bottom['color'])) $score += 20;
    if (isNeutral($top['color']) xor isNeutral($bottom['color'])) $score += 10; // one neutral, one accent
    if (isNeutral($shoes['color'])) $score += 10;

    // Occasion bias (simple rules)
    if ($occasion === 'casual') {
        // neutrals + one accent is great for casual
        $accentPieces = 0;
        if (!isNeutral($top['color'])) $accentPieces++;
        if (!isNeutral($bottom['color'])) $accentPieces++;
        if (!isNeutral($shoes['color'])) $accentPieces++;
        if ($accentPieces === 1) $score += 10;
    }

    // Penalty for too many accents
    $accents = 0;
    if (!isNeutral($top['color'])) $accents++;
    if (!isNeutral($bottom['color'])) $accents++;
    if ($accents >= 2) $score -= 10;

    return $score;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outfit Recommendations - FitCheck 2GO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .outfits {
            padding-top: 100px;
            min-height: calc(100vh - 100px);
            background-color: #f8f9fa;
        }
        
        .outfits-header {
            background-color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .outfits-header h1 {
            margin-bottom: 0;
        }
        
        .outfit-filters {
            background-color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }
        
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-end;
        }
        
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        .outfit-grid {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding: 10px 50px 20px;
        }
        
        .outfit-grid::-webkit-scrollbar { height: 10px; }
        .outfit-grid::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .outfit-grid::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
        .outfit-grid::-webkit-scrollbar-thumb:hover { background: #bbb; }
        
        .outfit-card {
            flex: 0 0 320px; /* fixed card width for horizontal scrolling */
            scroll-snap-align: start;
        }
        
        #outfitResults { position: relative; }
        
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.95);
            border: 1px solid #e0e0e0;
            box-shadow: var(--box-shadow);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 5;
            font-size: 24px;
            font-weight: bold;
        }
        .carousel-btn.prev { left: 0px; }
        .carousel-btn.next { right: 0px; }
        
        .outfit-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }
        
        .outfit-card:hover {
            transform: translateY(-5px);
        }
        
        .outfit-image {
            height: 250px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        
        .outfit-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .outfit-image .placeholder {
            font-size: 3rem;
            color: #ccc;
        }
        
        .outfit-style {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .outfit-items {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 20px;
        }
        
        .outfit-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: var(--border-radius);
        }
        
        .item-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
        }
        
        .outfit-score {
            background-color: var(--primary-color);
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: 600;
        }
        
        .outfit-actions {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(0, 0, 0, 0.8);
            padding: 15px;
            display: flex;
            justify-content: center;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .outfit-card:hover .outfit-actions {
            transform: translateY(0);
        }
        
        .btn-save-outfit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s ease;
        }
        
        .btn-save-outfit:hover {
            background-color: #0056b3;
        }
        
        .btn-save-outfit i {
            font-size: 14px;
        }
        
        .save-success {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            transform: translateY(-100px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .save-success.show {
            transform: translateY(0);
            opacity: 1;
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
        
        .loading {
            text-align: center;
            padding: 30px;
        }
        
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border-left-color: var(--primary-color);
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
                    <li><a href="wardrobe.php">My Wardrobe</a></li>
                    <li><a href="recommend_outfits.php" class="active">Recommended Outfits</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Outfits Content -->
    <section class="outfits">
        <div class="container">
            <div class="outfits-header">
                <h1>Recommendations</h1>
                <a href="wardrobe.php" class="btn btn-primary">Manage Wardrobe</a>
            </div>

            <?php if ($hasEnoughItems): ?>
            <div class="outfit-filters">
                <form id="recommendationForm" class="filter-form" action="#" method="get">
                    <div class="form-group">
                        <label for="style">Style</label>
                        <select id="style" name="style" class="form-control">
                            <option value="casual" selected>Casual</option>
                            <option value="business">Business</option>
                            <option value="formal">Formal</option>
                            <option value="streetwear">Streetwear</option>
                            <option value="party">Party</option>
                            <option value="athleisure">Athleisure</option>
                            <option value="minimalist">Minimalist</option>
                            <option value="preppy">Preppy</option>
                            <option value="grunge">Grunge</option>
                            <option value="oldmoney">Old Money</option>
                            <option value="glam">Glam</option>
                            <option value="y2k">Y2K</option>
                            <option value="indie">Indie</option>
                            <option value="cosplay">Cosplay</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Get Recommendations</button>
                </form>
            </div>
            <?php endif; ?>
            
            <?php if (!$hasEnoughItems): ?>
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <h2>Not enough items in your wardrobe</h2>
                    <p>Add at least one top, one bottom, and one pair of shoes to get outfit recommendations.</p>
                    <a href="wardrobe.php" class="btn btn-primary">Go to My Wardrobe</a>
                </div>
            <?php else: ?>
                <div id="outfitResults" class="mt-4">
                    <div class="loading" id="loadingIndicator" style="display: none;">
                        <div class="spinner"></div>
                        <p>Generating outfit recommendations...</p>
                    </div>
                    <button type="button" class="carousel-btn prev" id="prevBtn" aria-label="Previous">‹</button>
                    <div id="outfitGrid" class="outfit-grid" aria-label="Outfit results" tabindex="0"></div>
                    <button type="button" class="carousel-btn next" id="nextBtn" aria-label="Next">›</button>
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
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('recommendationForm');
            const loadingIndicator = document.getElementById('loadingIndicator');
            const outfitGrid = document.getElementById('outfitGrid');
            const prevBtn = document.querySelector('.carousel-btn.prev');
        const nextBtn = document.querySelector('.carousel-btn.next');

             // enable horizontal scroll buttons and accessibility helpers
    if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', () => {
                    outfitGrid.scrollBy({ left: -340, behavior: 'smooth' });
                });
                nextBtn.addEventListener('click', () => {
                    outfitGrid.scrollBy({ left: 340, behavior: 'smooth' });
                });
            }

             // convert vertical mouse wheel to horizontal scroll for convenience
            if (outfitGrid) {
                outfitGrid.addEventListener('wheel', (e) => {
                    if (Math.abs(e.deltaX) < Math.abs(e.deltaY)) {
                        outfitGrid.scrollBy({ left: e.deltaY, behavior: 'smooth' });
                        e.preventDefault();
                    }
                }, { passive: false });

                 // keyboard navigation for arrow keys
                outfitGrid.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowRight') {
                        outfitGrid.scrollBy({ left: 340, behavior: 'smooth' });
                    } else if (e.key === 'ArrowLeft') {
                        outfitGrid.scrollBy({ left: -340, behavior: 'smooth' });
                    }
                });
            }
            
            <?php if ($hasEnoughItems): ?>
            // Auto-submit on page load
            setTimeout(() => {
                getRecommendations();
            }, 500);
            <?php endif; ?>
            
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    getRecommendations();
                });
            }

            const styleSelect = document.getElementById('style');
            if (styleSelect) {
                styleSelect.addEventListener('change', () => {
                    getRecommendations();
                });
            }
            
            function getRecommendations() {
                const style = document.getElementById('style').value;
                
                // Show loading
                loadingIndicator.style.display = 'block';
                outfitGrid.innerHTML = '';
                
                // Fetch recommendations
                fetch(`recommend_outfits_api.php?style=${style}`)
                    .then(response => response.json())
                    .then(data => {
                        loadingIndicator.style.display = 'none';
                        
                        if (data.error) {
                            outfitGrid.innerHTML = `<div class="empty-state"><h2>Error</h2><p>${data.error}</p></div>`;
                            return;
                        }
                        
                        if (!data.outfits || data.outfits.length === 0) {
                            outfitGrid.innerHTML = `<div class="empty-state"><h2>No outfits found</h2><p>Try different criteria or add more items to your wardrobe.</p></div>`;
                            return;
                        }
                        
                        // Display outfits
                        let html = '';
                        data.outfits.forEach(outfit => {
                            const topColor = outfit.top.color.toLowerCase();
                            const bottomColor = outfit.bottom.color.toLowerCase();
                            const shoesColor = outfit.shoes.color.toLowerCase();
                            
                            html += `
                                <div class="outfit-card">
                                    <div class="outfit-image">
                                        <div class="outfit-style">${style.charAt(0).toUpperCase() + style.slice(1)}</div>
                                        <img src="${outfit.top.image_path || 'images/placeholder.png'}" alt="${outfit.top.name}">
                                    </div>
                                    <div class="outfit-items">
                                        <div class="outfit-item">
                                            <span class="item-color" style="background-color: ${topColor}"></span>
                                            <span>${outfit.top.name}</span>
                                        </div>
                                        <div class="outfit-item">
                                            <span class="item-color" style="background-color: ${bottomColor}"></span>
                                            <span>${outfit.bottom.name}</span>
                                        </div>
                                        <div class="outfit-item">
                                            <span class="item-color" style="background-color: ${shoesColor}"></span>
                                            <span>${outfit.shoes.name}</span>
                                        </div>
                                    </div>
                                    <div class="outfit-score">Score: ${outfit.score}/100</div>
                                    <div class="outfit-actions">
                                        <button class="btn-save-outfit" data-top="${outfit.top.id}" data-bottom="${outfit.bottom.id}" data-shoes="${outfit.shoes.id}">
                                            <i class="fas fa-heart"></i> Save to Wardrobe
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                        
                        outfitGrid.innerHTML = html;
                        
                        // Add event listeners to save buttons
                        document.querySelectorAll('.btn-save-outfit').forEach(button => {
                            button.addEventListener('click', function() {
                                const topId = this.getAttribute('data-top');
                                const bottomId = this.getAttribute('data-bottom');
                                const shoesId = this.getAttribute('data-shoes');
                                
                                saveOutfit(topId, bottomId, shoesId, style);
                            });
                        });
                    })
                    .catch(error => {
                        loadingIndicator.style.display = 'none';
                        outfitGrid.innerHTML = `<div class="empty-state"><h2>Error</h2><p>Failed to load recommendations. Please try again.</p></div>`;
                        console.error('Error:', error);
                    });
            }
            
            function saveOutfit(topId, bottomId, shoesId, style) {
                fetch('save_outfit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `top_id=${topId}&bottom_id=${bottomId}&shoes_id=${shoesId}&style=${style}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showSaveSuccess();
                    } else {
                        alert('Failed to save outfit: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while saving the outfit');
                });
            }
            
            function showSaveSuccess() {
                const notification = document.createElement('div');
                notification.className = 'save-success';
                notification.innerHTML = '<i class="fas fa-check-circle"></i> Outfit saved to your wardrobe!';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.classList.add('show');
                }, 100);
                
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }
        });
    </script>

</body>
</html>