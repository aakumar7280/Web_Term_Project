<?php 
$page_title = "Login - Computer Store";
require_once "./includes/header.php";
?>

<div class="login-container">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="login-card">
            <h2 class="text-center mb-4">Login</h2>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?php 
                    echo htmlspecialchars($_SESSION['error']); 
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="inputEmail" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="inputPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="inputPassword" name="password" required>
                </div>
                <div class="d-grid gap-2 mb-2">
                    <button type="submit" name="login_type" value="user" class="btn btn-primary btn-lg">Login</button>
                </div>
                <div class="d-grid gap-2 mb-3">
                    <button type="submit" name="login_type" value="admin" class="btn btn-outline-primary btn-lg">Login as Admin</button>
                </div>
                <div class="text-center">
                    <p class="mb-0">Don't have an account? <a href="signupform.php" class="text-primary">Register here</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
require_once "./includes/footer.php"; 
?>
