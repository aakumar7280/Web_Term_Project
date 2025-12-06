<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect if we're in a subdirectory and adjust paths
$base_path = (basename(dirname($_SERVER['PHP_SELF'])) === 'admin') ? '../' : './';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Computer Store'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/bootstrap.css">
    <!-- Font Awesome -->
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">
            <div class="container-fluid px-4">
                <!-- Left side: Logo, Products, Cart -->
                <div class="d-flex align-items-center">
                    <!-- Logo -->
                    <a class="navbar-brand d-flex align-items-center me-4" href="<?php echo $base_path; ?>index.php">
                        
                        <span class="fw-light fs-5">Computer Store</span>
                    </a>

                    <!-- Products Button -->
                    <a class="btn btn-link nav-link text-white text-decoration-none me-3" href="<?php echo $base_path; ?>products.php">
                        <i class="fas fa-box me-1"></i> Products
                    </a>

                    <!-- Cart Button -->
                    <a class="btn btn-link nav-link text-white text-decoration-none position-relative" href="<?php echo $base_path; ?>cart.php">
                        <i class="fas fa-shopping-cart me-1"></i> Cart
                        <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $_SESSION['cart_count']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Right side: Login and Theme Toggle -->
                <div class="d-flex align-items-center ms-auto">
                    <!-- Login/User -->
                    <?php if (isset($_SESSION['username'])): ?>
                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                            <a class="btn btn-link nav-link text-white text-decoration-none me-3" href="<?php echo $base_path; ?>admin/admin_dashboard.php">
                                <i class="fas fa-user-shield me-1"></i> Admin Dashboard
                            </a>
                        <?php endif; ?>
                        <a class="btn btn-link nav-link text-white text-decoration-none me-3" href="<?php echo $base_path; ?>logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    <?php else: ?>
                        <a class="btn btn-link nav-link text-white text-decoration-none me-3" href="<?php echo $base_path; ?>loginform.php">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                        <a class="btn btn-link nav-link text-white text-decoration-none me-3" href="<?php echo $base_path; ?>signupform.php">
                            <i class="fas fa-user-plus me-1"></i> Sign Up
                        </a>
                    <?php endif; ?>

                    <!-- Theme Toggle -->
                    <button class="btn btn-link nav-link text-white" id="themeToggle" onclick="toggleTheme()">
                        <i class="fas fa-sun" id="themeIcon"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>