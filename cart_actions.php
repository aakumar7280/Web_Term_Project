<?php
session_start();
header('Content-Type: application/json');

require_once "./database/db_connect.php";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : '';
$productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

switch ($action) {
    case 'add':
        // Check if product exists and has stock
        $query = "SELECT id, stock FROM products WHERE id = $productId";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
            
            if ($product['stock'] > 0) {
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId]++;
                } else {
                    $_SESSION['cart'][$productId] = 1;
                }
                
                // Update cart count in session
                $_SESSION['cart_count'] = array_sum($_SESSION['cart']);
                
                echo json_encode(['success' => true, 'cart_count' => $_SESSION['cart_count']]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Product out of stock']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Product not found']);
        }
        break;
        
    case 'update':
        $change = isset($_POST['change']) ? intval($_POST['change']) : 0;
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $change;
            
            // Remove if quantity is 0 or less
            if ($_SESSION['cart'][$productId] <= 0) {
                unset($_SESSION['cart'][$productId]);
            }
            
            // Update cart count
            $_SESSION['cart_count'] = array_sum($_SESSION['cart']);
            
            echo json_encode(['success' => true, 'cart_count' => $_SESSION['cart_count']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Item not in cart']);
        }
        break;
        
    case 'remove':
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $_SESSION['cart_count'] = array_sum($_SESSION['cart']);
            echo json_encode(['success' => true, 'cart_count' => $_SESSION['cart_count']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Item not in cart']);
        }
        break;
        
    case 'clear':
        $_SESSION['cart'] = [];
        $_SESSION['cart_count'] = 0;
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>
