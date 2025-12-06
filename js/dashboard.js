function showSection(section) {
    // Hide all sections
    document.querySelectorAll('.admin-section').forEach(s => s.classList.add('d-none'));
    
    // Show selected section
    document.getElementById(section + '-section').classList.remove('d-none');
    
    // Update active nav link
    document.querySelectorAll('.admin-sidebar .nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Load products when products section is shown
    if (section === 'products') {
        loadProducts();
    }
    
    // Load orders when orders section is shown
    if (section === 'orders') {
        loadOrders();
    }
}

function showAddProductForm() {
    document.getElementById('addProductForm').classList.remove('d-none');
    document.getElementById('editProductForm').classList.add('d-none');
}

function hideAddProductForm() {
    document.getElementById('addProductForm').classList.add('d-none');
}

function showEditProductForm() {
    document.getElementById('editProductForm').classList.remove('d-none');
    document.getElementById('addProductForm').classList.add('d-none');
}

function hideEditProductForm() {
    document.getElementById('editProductForm').classList.add('d-none');
}

function loadProducts() {
    console.log('Loading products...');
    fetch('get_products.php')
        .then(response => {
            console.log('Response received:', response);
            return response.json();
        })
        .then(products => {
            console.log('Products loaded:', products);
            const tbody = document.getElementById('productsTableBody');
            if (products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No products found. Add your first product!</td></tr>';
            } else {
                tbody.innerHTML = products.map(product => `
                    <tr>
                        <td>${product.id}</td>
                        <td>${product.name}</td>
                        <td>${product.category}</td>
                        <td>$${parseFloat(product.price).toFixed(2)}</td>
                        <td>${product.stock}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editProduct(${product.id})">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">
                                Delete
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            alert('Error loading products. Check console for details.');
        });
}

function editProduct(id) {
    // Fetch product details
    fetch('get_products.php?id=' + id)
        .then(response => response.json())
        .then(products => {
            const product = products[0];
            if (product) {
                // Populate edit form
                document.getElementById('edit_product_id').value = product.id;
                document.getElementById('edit_product_name').value = product.name;
                document.getElementById('edit_category').value = product.category;
                document.getElementById('edit_price').value = product.price;
                document.getElementById('edit_stock').value = product.stock;
                document.getElementById('edit_description').value = product.description;
                document.getElementById('current_image_name').textContent = product.image ? 'Current: ' + product.image : '';
                
                // Show edit form
                showEditProductForm();
                
                // Scroll to form
                document.getElementById('editProductForm').scrollIntoView({ behavior: 'smooth' });
            }
        })
        .catch(error => {
            console.error('Error loading product:', error);
            alert('Error loading product details');
        });
}

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        fetch('delete_product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadProducts();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
}

// Load products on page load if products section is visible
document.addEventListener('DOMContentLoaded', function() {
    const productsSection = document.getElementById('products-section');
    if (productsSection && !productsSection.classList.contains('d-none')) {
        loadProducts();
    }
});

// Load orders
function loadOrders() {
    console.log('Loading orders...');
    fetch('get_orders.php')
        .then(response => response.json())
        .then(orders => {
            console.log('Orders loaded:', orders);
            const tbody = document.getElementById('ordersTableBody');
            
            // Check if there's an error
            if (orders.error) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error: ' + orders.error + '</td></tr>';
                return;
            }
            
            if (!Array.isArray(orders) || orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No orders yet.</td></tr>';
            } else {
                tbody.innerHTML = orders.map(order => {
                    let items = [];
                    try {
                        items = JSON.parse(order.items);
                    } catch(e) {
                        console.error('Error parsing items:', e);
                        items = [];
                    }
                    const itemsList = items.map(item => `<div class="text-white">${item.name} (x${item.quantity})</div>`).join('');
                    const orderDate = new Date(order.order_date).toLocaleDateString();
                    
                    let statusBadge = '';
                    let actionButtons = '';
                    
                    if (order.status === 'pending') {
                        statusBadge = '<span class="badge bg-warning">Pending</span>';
                        actionButtons = `
                            <button class="btn btn-sm btn-success" onclick="approveOrder(${order.id})">
                                Approve
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="cancelOrder(${order.id})">
                                Cancel
                            </button>
                        `;
                    } else if (order.status === 'approved') {
                        statusBadge = '<span class="badge bg-success">Approved</span>';
                        actionButtons = '<span class="text-muted">Completed</span>';
                    } else {
                        statusBadge = '<span class="badge bg-danger">Cancelled</span>';
                        actionButtons = '<span class="text-muted">Cancelled</span>';
                    }
                    
                    return `
                        <tr>
                            <td>#${order.id}</td>
                            <td>${order.username}</td>
                            <td>${orderDate}</td>
                            <td>$${parseFloat(order.total_amount).toFixed(2)}</td>
                            <td>${statusBadge}</td>
                            <td>${actionButtons}</td>
                        </tr>
                        <tr>
                            <td colspan="6" class="small"><strong class="text-white">Items:</strong> ${itemsList}</td>
                        </tr>
                    `;
                }).join('');
            }
        })
        .catch(error => {
            console.error('Error loading orders:', error);
        });
}

// Approve order
function approveOrder(orderId) {
    if (confirm('Approve this order? Stock will be deducted from inventory.')) {
        fetch('approve_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order approved successfully!');
                loadOrders();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error approving order:', error);
            alert('Error approving order');
        });
    }
}

// Cancel order
function cancelOrder(orderId) {
    if (confirm('Cancel this order?')) {
        fetch('cancel_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + orderId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Order cancelled');
                loadOrders();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error cancelling order:', error);
            alert('Error cancelling order');
        });
    }
}
