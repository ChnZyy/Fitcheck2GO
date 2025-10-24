<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitCheck 2GO - Your Personal Wardrobe Assistant</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>FitCheck<span>2GO</span></h1>
            </div>
            <div class="nav-links" id="navLinks">
                <ul>
                    <li><a href="#home" class="active">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <?php if ($isLoggedIn): ?>
                    <span class="welcome">Welcome, <?php echo htmlspecialchars($username); ?>!</span>
                    <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Simplify Your Wardrobe Management</h1>
                <p>FitCheck 2GO helps you organize your clothing items, create stylish outfit combinations, and never worry about what to wear again.</p>
                <div class="cta-buttons">
                    <?php if ($isLoggedIn): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-large">Go to Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-large">Get Started</a>
                    <?php endif; ?>
                    <a href="#features" class="btn btn-secondary btn-large">Learn More</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="images/hero-image.svg" alt="FitCheck 2GO App Preview">
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Key Features</h2>
                <p>Discover how FitCheck 2GO can transform your wardrobe experience</p>
            </div>
            <div class="features-grid">
                <div class="feature-card"><i class="fas fa-tshirt"></i>
                    <h3>Wardrobe Catalog</h3>
                    <p>Upload and categorize all your clothing items in one place for easy access and management.</p>
                </div>
                <div class="feature-card"><i class="fas fa-magic"></i>
                    <h3>Outfit Generator</h3>
                    <p>Create perfect outfit combinations with our smart algorithm based on your preferences.</p>
                </div>
                <div class="feature-card"><i class="fas fa-calendar-alt"></i>
                    <h3>Outfit Planning</h3>
                    <p>Plan your outfits ahead of time and save them for future reference.</p>
                </div>
                <div class="feature-card"><i class="fas fa-cloud"></i>
                    <h3>Cloud Storage</h3>
                    <p>Access your wardrobe from anywhere, anytime with secure cloud storage.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p>Get started with FitCheck 2GO in just a few simple steps</p>
            </div>
            <div class="steps">
                <?php
                $steps = [
                    ["Create an Account", "Sign up for free and set up your personal profile."],
                    ["Upload Your Clothes", "Take photos of your clothing items and categorize them."],
                    ["Create Outfits", "Mix and match items or use our outfit generator."],
                    ["Plan & Save", "Schedule outfits for specific dates and save your favorites."]
                ];
                foreach ($steps as $index => $step): ?>
                    <div class="step">
                        <div class="step-number"><?php echo $index + 1; ?></div>
                        <div class="step-content">
                            <h3><?php echo $step[0]; ?></h3>
                            <p><?php echo $step[1]; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>What Our Users Say</h2>
                <p>Join thousands of satisfied users who have transformed their wardrobe experience</p>
            </div>
            <?php
            $testimonials = [
                ["Sarah Johnson", "Fashion Enthusiast", "user1.svg", "FitCheck 2GO has completely changed how I organize my clothes. I save so much time in the morning now!"],
                ["Michael Chen", "Business Professional", "user2.svg", "The outfit generator is amazing! It creates combinations I would never have thought of myself."],
                ["Emma Rodriguez", "Travel Blogger", "user3.svg", "I travel a lot for work, and being able to plan my outfits ahead of time has been a game-changer."]
            ];
            ?>
            <div class="testimonial-slider">
                <?php foreach ($testimonials as $t): ?>
                    <div class="testimonial">
                        <div class="testimonial-content"><p>"<?php echo $t[3]; ?>"</p></div>
                        <div class="testimonial-author">
                            <img src="images/<?php echo $t[2]; ?>" alt="User Avatar">
                            <div class="author-info">
                                <h4><?php echo $t[0]; ?></h4>
                                <p><?php echo $t[1]; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Transform Your Wardrobe Experience?</h2>
            <p>Join FitCheck 2GO today and never worry about what to wear again.</p>
            <a href="register.php" class="btn btn-primary btn-large">Get Started For Free</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> FitCheck 2GO. All rights reserved.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
