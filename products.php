<?php
$page_title = "Products - Computer Store";
require_once "./includes/header.php";
require_once "./database/db_connect.php";

// Get search query if exists
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build query
if (!empty($search)) {
    $query = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' OR category LIKE '%$search%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM products ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);
?>

<div class="products-page">
    <div class="container py-5">
        <h2 class="mb-4">Our Products</h2>
        
        <!-- Search Bar -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8">
                <form action="products.php" method="GET" class="search-form">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search for products..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </form>
            </div>
        </div>
        
        <?php if (!empty($search)): ?>
            <p class="text-white-50 mb-4">Search results for: "<?php echo htmlspecialchars($search); ?>"</p>
        <?php endif; ?>
        
        <div class="row g-4">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($product = mysqli_fetch_assoc($result)): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card product-card bg-dark border-secondary h-100">
                            <?php if (!empty($product['image'])): ?>
                                <img src="./images/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text text-muted small"><?php echo htmlspecialchars($product['category']); ?></p>
                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 class="mb-0 text-primary">$<?php echo number_format($product['price'], 2); ?></h4>
                                        <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                        </span>
                                    </div>
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn btn-primary w-100" onclick="addToCart(<?php echo $product['id']; ?>)">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-secondary w-100" disabled>Out of Stock</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        <?php echo !empty($search) ? 'No products found matching your search.' : 'No products available at the moment.'; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch('cart_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add&product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Product added to cart!');
            // Update cart count in header if element exists
            const cartBadge = document.querySelector('.badge.rounded-pill.bg-danger');
            if (cartBadge) {
                cartBadge.textContent = data.cart_count;
            }
        } else {
            alert(data.error || 'Error adding to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding to cart');
    });
}
</script>

<?php 
require_once "./includes/footer.php";
?>