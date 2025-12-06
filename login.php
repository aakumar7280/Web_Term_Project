<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "database/db_connect.php";

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $login_type = isset($_POST['login_type']) ? $_POST['login_type'] : 'user';

    $query = "SELECT username, password, is_admin FROM personal_info WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $dbpassword = $row['password'];

        if (password_verify($password, $dbpassword)) {
            // Check if login type matches user's admin status
            if ($login_type === 'admin' && $row['is_admin'] != 1) {
                $_SESSION['error'] = "You are not authorized to login as admin";
                header("Location: loginform.php");
                exit();
            }
            
            $_SESSION['username'] = $row['username'];
            // Only set admin session if they logged in as admin
            if ($login_type === 'admin' && $row['is_admin'] == 1) {
                $_SESSION['is_admin'] = 1;
            } else {
                $_SESSION['is_admin'] = 0;
            }
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password";
            header("Location: loginform.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "User not found";
        header("Location: loginform.php");
        exit();
    }
} else {
    header("Location: loginform.php");
    exit();
}
?>
