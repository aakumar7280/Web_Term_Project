<?php 
$page_title = "Sign Up - Computer Store";
require_once "./includes/header.php";
?>

<div class="login-container">
  <div class="container mt-5" style="max-width:900px;">
    <div class="signup-card">
      <h2 class="text-center mb-4">Create Account</h2>
      
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
          <?php 
          echo htmlspecialchars($_SESSION['error']); 
          unset($_SESSION['error']);
          ?>
        </div>
      <?php endif; ?>
      
      <form action="signup.php" method="post">
        <div class="row mb-3">
          <div class="col">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="firstname" required>
          </div>
          <div class="col">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="lastname" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">User Name</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="col">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="col">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" class="form-control" name="address" required>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="city" required>
          </div>
          <div class="col">
            <label class="form-label">Province</label>
            <select class="form-select" name="province" required>
              <option value="" disabled selected>Choose...</option>
              <option value="AB">Alberta</option>
              <option value="BC">British Columbia</option>
              <option value="MB">Manitoba</option>
              <option value="NB">New Brunswick</option>
              <option value="NL">Newfoundland and Labrador</option>
              <option value="NS">Nova Scotia</option>
              <option value="ON">Ontario</option>
              <option value="PE">Prince Edward Island</option>
              <option value="QC">Quebec</option>
              <option value="SK">Saskatchewan</option>
              <option value="NT">Northwest Territories</option>
              <option value="NU">Nunavut</option>
              <option value="YT">Yukon</option>
            </select>
          </div>
          <div class="col">
            <label class="form-label">Postal Code</label>
            <input type="text" class="form-control" name="postalcode" required>
          </div>
        </div>

        <div class="mb-3">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="isAdminToggle" name="is_admin" value="1">
            <label class="form-check-label" for="isAdminToggle">
              Register as Admin
            </label>
          </div>
        </div>

        <div class="d-grid gap-2 mb-3">
          <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
        </div>
        
        <div class="text-center">
          <p class="mb-0">Already have an account? <a href="loginform.php" class="text-primary">Login here</a></p>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="./js/validate_pass.js"></script>

<?php 
require_once "./includes/footer.php"; 
?>
