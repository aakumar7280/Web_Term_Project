<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../loginform.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "../database/db_connect.php";
    
    // Check if connection was successful
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Get and sanitize form data
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle image upload
    $image_name = null;
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        // Use relative path from admin folder
        $target_dir = dirname(__DIR__) . "/images/";
        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $image_name = uniqid() . '_' . time() . '.' . $file_extension;
        $target_file = $target_dir . $image_name;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES['product_image']['tmp_name']);
        if ($check !== false) {
            // Create directory if it doesn't exist
            if (!is_dir($target_dir)) {
                if (!mkdir($target_dir, 0755, true)) {
                    $_SESSION['error'] = "Failed to create images directory";
                    header("Location: admin_dashboard.php");
                    exit();
                }
            }
            
            // Check if directory is writable
            if (!is_writable($target_dir)) {
                $_SESSION['error'] = "Images folder is not writable. Path: " . $target_dir;
                header("Location: admin_dashboard.php");
                exit();
            }
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
                // Image uploaded successfully
            } else {
                $_SESSION['error'] = "Failed to move uploaded file. Check XAMPP permissions.";
                header("Location: admin_dashboard.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "File is not an image";
            header("Location: admin_dashboard.php");
            exit();
        }
    }

    // Insert product into database
    $insert_query = "INSERT INTO products (name, category, price, stock, description, image) 
                     VALUES ('$product_name', '$category', '$price', '$stock', '$description', '$image_name')";

    if (mysqli_query($conn, $insert_query)) {
        $_SESSION['success'] = "Product added successfully";
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to add product: " . mysqli_error($conn);
        header("Location: admin_dashboard.php");
        exit();
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
