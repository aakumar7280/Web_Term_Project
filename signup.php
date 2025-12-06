<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "database/db_connect.php";
    
    // Check if connection was successful
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Get and sanitize form data
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $province = mysqli_real_escape_string($conn, $_POST['province']);
    $postalcode = mysqli_real_escape_string($conn, $_POST['postalcode']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    // Validate password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: signupform.php");
        exit();
    }

    // Check if email already exists
    $check_query = "SELECT email FROM personal_info WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Email already registered";
        header("Location: signupform.php");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $insert_query = "INSERT INTO personal_info (firstname, lastname, username, email, password, address, city, province, postalcode, is_admin) 
                     VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password', '$address', '$city', '$province', '$postalcode', '$is_admin')";

    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['username'] = $username;
        $_SESSION['is_admin'] = $is_admin;
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Registration failed: " . mysqli_error($conn);
        header("Location: signupform.php");
        exit();
    }
} else {
    header("Location: signupform.php");
    exit();
}
?>
