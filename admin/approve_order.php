<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in as admin
if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

require_once "../database/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = intval($_POST['order_id']);
    
    // Get order details
    $orderQuery = "SELECT * FROM orders WHERE id = $orderId AND status = 'pending'";
    $orderResult = mysqli_query($conn, $orderQuery);
    
    if ($orderResult && mysqli_num_rows($orderResult) > 0) {
        $order = mysqli_fetch_assoc($orderResult);
        $items = json_decode($order['items'], true);
        
        // Check stock availability for all items
        $canApprove = true;
        $stockErrors = [];
        
        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = $item['quantity'];
            
            $stockQuery = "SELECT stock, name FROM products WHERE id = $productId";
            $stockResult = mysqli_query($conn, $stockQuery);
            
            if ($stockResult && mysqli_num_rows($stockResult) > 0) {
                $product = mysqli_fetch_assoc($stockResult);
                if ($product['stock'] < $quantity) {
                    $canApprove = false;
                    $stockErrors[] = $product['name'] . " (only " . $product['stock'] . " available)";
                }
            }
        }
        
        if ($canApprove) {
            // Deduct stock for each item
            foreach ($items as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];
                
                $updateQuery = "UPDATE products SET stock = stock - $quantity WHERE id = $productId";
                mysqli_query($conn, $updateQuery);
            }
            
            // Update order status
            $updateOrder = "UPDATE orders SET status = 'approved' WHERE id = $orderId";
            
            if (mysqli_query($conn, $updateOrder)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to update order status']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Insufficient stock for: ' . implode(', ', $stockErrors)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Order not found or already processed']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
