<?php
$page_title = "Checkout - Computer Store";
require_once "./includes/header.php";
require_once "./database/db_connect.php";

// Check for success message first (before cart check)
$showSuccess = isset($_GET['success']) && $_GET['success'] == 1 && isset($_SESSION['checkout_success']);
if ($showSuccess) {
    unset($_SESSION['checkout_success']);
}

// Redirect if cart is empty (but not if showing success)
if (!$showSuccess && (!isset($_SESSION['cart']) || empty($_SESSION['cart']))) {
    header("Location: cart.php");
    exit();
}

$errors = [];
$stockIssues = [];
$cartItems = [];
$subtotal = 0;

// Only process cart items if not showing success
if (!$showSuccess && !empty($_SESSION['cart'])) {
    // Check stock availability for all items
    $productIds = implode(',', array_keys($_SESSION['cart']));
    $query = "SELECT * FROM products WHERE id IN ($productIds)";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($product = mysqli_fetch_assoc($result)) {
            $requestedQty = $_SESSION['cart'][$product['id']];
            $availableStock = $product['stock'];
            
            $cartItems[] = [
                'product' => $product,
                'quantity' => $requestedQty,
                'total' => $product['price'] * $requestedQty
            ];
            
            $subtotal += $product['price'] * $requestedQty;
            
            // Check if requested quantity exceeds stock
            if ($requestedQty > $availableStock) {
                $stockIssues[] = [
                    'name' => $product['name'],
                    'requested' => $requestedQty,
                    'available' => $availableStock
                ];
            }
        }
    }
}

$tax = $subtotal * 0.13;
$total = $subtotal + $tax;

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {
    // Re-check stock before processing
    $canProceed = true;
    $stockIssues = [];
    
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $checkQuery = "SELECT id, name, stock FROM products WHERE id = $productId";
        $checkResult = mysqli_query($conn, $checkQuery);
        
        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
            $product = mysqli_fetch_assoc($checkResult);
            
            if ($quantity > $product['stock']) {
                $canProceed = false;
                $stockIssues[] = [
                    'name' => $product['name'],
                    'requested' => $quantity,
                    'available' => $product['stock']
                ];
            }
        }
    }
    
    if ($canProceed) {
        // Prepare order items data
        $orderItems = [];
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $productQuery = "SELECT name, price FROM products WHERE id = $productId";
            $productResult = mysqli_query($conn, $productQuery);
            if ($productResult && mysqli_num_rows($productResult) > 0) {
                $product = mysqli_fetch_assoc($productResult);
                $orderItems[] = [
                    'product_id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity
                ];
            }
        }
        
        // Save order to database
        $username = isset($_SESSION['username']) ? mysqli_real_escape_string($conn, $_SESSION['username']) : 'guest';
        $userId = null;
        
        if (isset($_SESSION['username'])) {
            $userQuery = "SELECT id FROM personal_info WHERE username = '$username'";
            $userResult = mysqli_query($conn, $userQuery);
            if ($userResult && mysqli_num_rows($userResult) > 0) {
                $userId = mysqli_fetch_assoc($userResult)['id'];
            }
        }
        
        $itemsJson = mysqli_real_escape_string($conn, json_encode($orderItems));
        $totalAmount = $total;
        $taxAmount = $tax;
        
        $orderQuery = "INSERT INTO orders (user_id, username, total_amount, tax_amount, items, status) 
                      VALUES (" . ($userId ? $userId : "NULL") . ", '$username', $totalAmount, $taxAmount, '$itemsJson', 'pending')";
        
        if (mysqli_query($conn, $orderQuery)) {
            // Clear cart
            $_SESSION['cart'] = [];
            $_SESSION['cart_count'] = 0;
            
            // Redirect to success page
            $_SESSION['checkout_success'] = true;
            header("Location: checkout.php?success=1");
            exit();
        } else {
            $stockIssues[] = [
                'name' => 'System Error',
                'requested' => 0,
                'available' => 0
            ];
        }
    }
}
?>

<div class="checkout-page">
    <div class="container py-5">
        <h2 class="mb-4 text-white">Checkout</h2>
        
        <?php if ($showSuccess): ?>
            <!-- Success Message -->
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h3 class="text-white">Order Placed Successfully!</h3>
                <p class="text-muted">Thank you for your purchase. Your order has been processed.</p>
                <a href="products.php" class="btn btn-primary mt-3">
                    <i class="fas fa-box me-2"></i>Continue Shopping
                </a>
            </div>
        <?php elseif (!empty($stockIssues)): ?>
            <!-- Stock Issues Alert -->
            <div class="alert alert-danger">
                <h5><i class="fas fa-exclamation-triangle me-2"></i>Stock Availability Issues</h5>
                <p>Some items in your cart exceed available stock:</p>
                <ul class="mb-3">
                    <?php foreach ($stockIssues as $issue): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($issue['name']); ?></strong>: 
                            You requested <?php echo $issue['requested']; ?>, 
                            but only <?php echo $issue['available']; ?> available
                            <?php if ($issue['available'] == 0): ?>
                                <span class="badge bg-danger ms-2">Out of Stock</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="mb-0">Please update your cart quantities before proceeding.</p>
                <a href="cart.php" class="btn btn-warning mt-3">
                    <i class="fas fa-shopping-cart me-2"></i>Update Cart
                </a>
            </div>
        <?php else: ?>
            <!-- Checkout Form -->
            <div class="row">
                <!-- Order Summary -->
                <div class="col-lg-8">
                    <div class="card bg-dark border-secondary mb-4">
                        <div class="card-header bg-dark border-secondary">
                            <h5 class="mb-0 text-white">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-dark mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Stock</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cartItems as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if (!empty($item['product']['image'])): ?>
                                                            <img src="./images/<?php echo htmlspecialchars($item['product']['image']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($item['product']['name']); ?>"
                                                                 class="cart-item-image me-3">
                                                        <?php endif; ?>
                                                        <span><?php echo htmlspecialchars($item['product']['name']); ?></span>
                                                    </div>
                                                </td>
                                                <td>$<?php echo number_format($item['product']['price'], 2); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>
                                                    <?php if ($item['product']['stock'] > 0): ?>
                                                        <span class="badge bg-success"><?php echo $item['product']['stock']; ?> in stock</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Out of stock</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>$<?php echo number_format($item['total'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Summary -->
                <div class="col-lg-4">
                    <div class="card bg-dark border-secondary">
                        <div class="card-header bg-dark border-secondary">
                            <h5 class="mb-0 text-white">Payment Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white">Subtotal</span>
                                <span class="text-white">$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white">Tax (13%)</span>
                                <span class="text-white">$<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <hr class="border-secondary">
                            <div class="d-flex justify-content-between mb-4">
                                <strong class="text-white">Total</strong>
                                <strong class="text-white">$<?php echo number_format($total, 2); ?></strong>
                            </div>
                            
                            <form method="POST">
                                <button type="submit" name="confirm_checkout" class="btn btn-success w-100 btn-lg">
                                    <i class="fas fa-check me-2"></i>Confirm Purchase
                                </button>
                            </form>
                            
                            <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
require_once "./includes/footer.php";
?>
