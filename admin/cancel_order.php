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
    
    // Update order status to cancelled
    $updateQuery = "UPDATE orders SET status = 'cancelled' WHERE id = $orderId AND status = 'pending'";
    
    if (mysqli_query($conn, $updateQuery)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Order not found or already processed']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to cancel order']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
