<?php
session_start();
require_once 'db_config.php'; // Database connection

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($usernameOrEmail) && !empty($password)) {
        // Check if user exists (by username or email)
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Store user info in session
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "User not found. Please check your credentials.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FitCheck 2GO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    .auth-form-container {
        padding-top: 120px;
        padding-bottom: 80px;
        min-height: calc(100vh - 200px);
    }
    
    .auth-form {
        max-width: 500px;
        margin: 0 auto;
        background-color: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 40px;
    }
    
    .auth-form h2 {
        margin-bottom: 30px;
        text-align: center;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: var(--border-radius);
        font-size: 16px;
        transition: var(--transition);
    }
    
    .form-group input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.2);
    }
    
    .form-footer {
        margin-top: 30px;
        text-align: center;
    }
    
    .form-footer p {
        margin-top: 20px;
    }
    
    .error-message {
        color: #e74c3c;
        background-color: #fdf3f2;
        padding: 10px 15px;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }
    
    .success-message {
        color: #27ae60;
        background-color: #eafaf1;
        padding: 10px 15px;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }
    
</style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1><a href="index.html">FitCheck<span>2GO</span></a></h1>
            </div>
            <div class="nav-links" id="navLinks">
                <ul>
                    <li><a href="index.html#home">Home</a></li>
                    <li><a href="index.html#features">Features</a></li>
                    <li><a href="index.html#how-it-works">How It Works</a></li>
                    <li><a href="index.html#testimonials">Testimonials</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <a href="login.php" class="btn btn-outline active">Login</a>
                <a href="register.php" class="btn btn-primary">Sign Up</a>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <section class="auth-form-container">
        <div class="container">
            <form class="auth-form" action="login.php" method="post">
                <h2>Login to Your Account</h2>
                
                <?php if ($error): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Enter your Username </label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember" style="display: inline; margin-left: 5px;">Remember me</label>
                        </div>
                        <a href="forgot_password.php" style="color: var(--primary-color);">Forgot Password?</a>
                    </div>
                </div>
                
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Login</button>
                    <p>Don't have an account? <a href="register.php" style="color: var(--primary-color);">Sign up</a></p>
                </div>
            </form>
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
</body>
</html>
