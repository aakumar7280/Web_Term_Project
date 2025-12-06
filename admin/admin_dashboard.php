<?php 
$page_title = "Admin Dashboard - Computer Store";
require_once "../includes/header.php";

// Check if user is logged in as admin
if (!isset($_SESSION['username']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../loginform.php");
    exit();
}

// Get dashboard statistics
require_once "../database/db_connect.php";

$totalProducts = 0;
$totalOrders = 0;
$totalUsers = 0;

// Count products
$productQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
if ($productQuery) {
    $totalProducts = mysqli_fetch_assoc($productQuery)['count'];
}

// Count pending orders
$orderQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
if ($orderQuery) {
    $totalOrders = mysqli_fetch_assoc($orderQuery)['count'];
}

// Count users
$userQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM personal_info");
if ($userQuery) {
    $totalUsers = mysqli_fetch_assoc($userQuery)['count'];
}
?>

<div class="admin-dashboard">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="container-fluid pt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo htmlspecialchars($_SESSION['error']); 
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="container-fluid pt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo htmlspecialchars($_SESSION['success']); 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
    <div class="container-fluid py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="admin-sidebar bg-dark border-end border-secondary vh-100 position-sticky top-0">
                    <div class="p-3">
                        <h5 class="text-white mb-4">
                            <i class="fas fa-user-shield me-2"></i>Admin Panel
                        </h5>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a class="nav-link text-white active" href="#" onclick="showSection('overview')">
                                    <i class="fas fa-chart-line me-2"></i>Overview
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link text-white" href="#" onclick="showSection('products')">
                                    <i class="fas fa-box me-2"></i>Manage Products
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link text-white" href="#" onclick="showSection('orders')">
                                    <i class="fas fa-shopping-bag me-2"></i>View Orders
                                </a>
                            </li>
                            <li class="nav-item mb-2">
                                <a class="nav-link text-white" href="../index.php">
                                    <i class="fas fa-home me-2"></i>Back to Store
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Overview Section -->
                <div id="overview-section" class="admin-section">
                    <h2 class="mb-4">Dashboard Overview</h2>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-box text-primary me-2"></i>Total Products
                                    </h5>
                                    <h2 class="card-text" id="totalProducts"><?php echo $totalProducts; ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-shopping-cart text-success me-2"></i>Pending Orders
                                    </h5>
                                    <h2 class="card-text"><?php echo $totalOrders; ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-dark border-secondary">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-users text-info me-2"></i>Total Users
                                    </h5>
                                    <h2 class="card-text" id="totalUsers"><?php echo $totalUsers; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Section -->
                <div id="products-section" class="admin-section d-none">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Manage Products</h2>
                        <button class="btn btn-primary" onclick="showAddProductForm()">
                            <i class="fas fa-plus me-2"></i>Add New Product
                        </button>
                    </div>

                    <!-- Add Product Form -->
                    <div id="addProductForm" class="card bg-dark border-secondary mb-4 d-none">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Add New Product</h5>
                            <form action="admin_add_product.php" method="POST" enctype="multipart/form-data">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" name="product_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Category</label>
                                        <select class="form-select" name="category" required>
                                            <option value="">Choose...</option>
                                            <option value="Laptops">Laptops</option>
                                            <option value="Desktops">Desktops</option>
                                            <option value="Accessories">Accessories</option>
                                            <option value="Components">Components</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Price ($)</label>
                                        <input type="number" step="0.01" class="form-control" name="price" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control" name="stock" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Product Image</label>
                                    <input type="file" class="form-control" name="product_image" accept="image/*">
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Add Product</button>
                                    <button type="button" class="btn btn-secondary" onclick="hideAddProductForm()">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Edit Product Form -->
                    <div id="editProductForm" class="card bg-dark border-secondary mb-4 d-none">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Edit Product</h5>
                            <form action="admin_edit_product.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" id="edit_product_id" name="product_id">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Category</label>
                                        <select class="form-select" id="edit_category" name="category" required>
                                            <option value="">Choose...</option>
                                            <option value="Laptops">Laptops</option>
                                            <option value="Desktops">Desktops</option>
                                            <option value="Accessories">Accessories</option>
                                            <option value="Components">Components</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Price ($)</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_price" name="price" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control" id="edit_stock" name="stock" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Product Image (leave empty to keep current)</label>
                                    <input type="file" class="form-control" name="product_image" accept="image/*">
                                    <small class="text-muted" id="current_image_name"></small>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Update Product</button>
                                    <button type="button" class="btn btn-secondary" onclick="hideEditProductForm()">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Products List -->
                    <div class="card bg-dark border-secondary">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productsTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center">No products found. Add your first product!</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Section -->
                <div id="orders-section" class="admin-section d-none">
                    <h2 class="mb-4">User Orders</h2>
                    <div class="card bg-dark border-secondary">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ordersTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center">No orders yet.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../js/dashboard.js"></script>
<script>
// Load products immediately when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Auto-load products when manage products section is visible
    setTimeout(function() {
        const productsSection = document.getElementById('products-section');
        if (productsSection && !productsSection.classList.contains('d-none')) {
            loadProducts();
        }
    }, 100);
});
</script>

<?php 
require_once "../includes/footer.php"; 
?>
