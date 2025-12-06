<?php
$page_title = "Cart - Computer Store";
require_once "./includes/header.php";
require_once "./database/db_connect.php";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate cart totals
$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $productIds = implode(',', array_keys($_SESSION['cart']));
    $query = "SELECT * FROM products WHERE id IN ($productIds)";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        while ($product = mysqli_fetch_assoc($result)) {
            $quantity = $_SESSION['cart'][$product['id']];
            $itemTotal = $product['price'] * $quantity;
            $subtotal += $itemTotal;
            
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'total' => $itemTotal
            ];
        }
    }
}

$tax = $subtotal * 0.13; // 13% tax
$total = $subtotal + $tax;
?>

<div class="cart-page">
    <div class="container py-5">
        <h2 class="mb-4">Shopping Cart</h2>
        
        <?php if (empty($cartItems)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h4>Your cart is empty</h4>
                <p class="text-muted">Looks like you haven't added any products yet.</p>
                <a href="products.php" class="btn btn-primary mt-3">
                    <i class="fas fa-box me-2"></i>Browse Products
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card bg-dark border-secondary mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-dark mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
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
                                                        <?php else: ?>
                                                            <div class="cart-item-placeholder me-3">
                                                                <i class="fas fa-image"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <h6 class="mb-0"><?php echo htmlspecialchars($item['product']['name']); ?></h6>
                                                            <small class="text-muted"><?php echo htmlspecialchars($item['product']['category']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>$<?php echo number_format($item['product']['price'], 2); ?></td>
                                                <td>
                                                    <div class="input-group input-group-sm" style="width: 120px;">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, -1)">
                                                            -
                                                        </button>
                                                        <input type="text" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                                                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, 1)">
                                                            +
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>$<?php echo number_format($item['total'], 2); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)">
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card bg-dark border-secondary">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Order Summary</h5>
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
                            <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-lock me-2"></i>Proceed to Checkout
                            </a>
                            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="./js/cart.js"></script>

<?php 
require_once "./includes/footer.php";
?>
