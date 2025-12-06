<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../loginform.php");
    exit();
}

require_once "../database/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id']);
    $productName = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle image upload if a new image is provided
    $imageName = null;
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['product_image']['tmp_name'];
        $imageName = time() . '_' . $_FILES['product_image']['name'];
        $uploadDir = '../images/';
        $destPath = $uploadDir . $imageName;
        
        if (!move_uploaded_file($imageTmpPath, $destPath)) {
            $_SESSION['error'] = "Failed to upload image.";
            header("Location: admin_dashboard.php");
            exit();
        }
    }
    
    // Build update query
    if ($imageName) {
        $query = "UPDATE products SET 
                  name = '$productName',
                  category = '$category',
                  price = $price,
                  stock = $stock,
                  description = '$description',
                  image = '$imageName'
                  WHERE id = $productId";
    } else {
        $query = "UPDATE products SET 
                  name = '$productName',
                  category = '$category',
                  price = $price,
                  stock = $stock,
                  description = '$description'
                  WHERE id = $productId";
    }
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Product updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating product: " . mysqli_error($conn);
    }
    
    header("Location: admin_dashboard.php");
    exit();
}
?>
