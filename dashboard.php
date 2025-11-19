<?php
session_start();
include '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cake Bakery</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .header {
            background: #333;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar {
            background: #555;
            color: white;
            width: 250px;
            height: calc(100vh - 60px);
            position: fixed;
        }
        .sidebar ul {
            list-style: none;
            padding: 1rem 0;
        }
        .sidebar li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 1rem 2rem;
            transition: background 0.3s;
        }
        .sidebar li a:hover {
            background: #666;
        }
        .content {
            margin-left: 250px;
            padding: 2rem;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .table {
            width: 100%;
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .table table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <div>
            Welcome, <?php echo $_SESSION['admin_username']; ?> | 
            <a href="logout.php" style="color: white;">Logout</a>
        </div>
    </div>

    <div class="sidebar">
        <ul>
            <li><a href="#" onclick="showTab('products')">Manage Products</a></li>
            <li><a href="#" onclick="showTab('orders')">Manage Orders</a></li>
            <li><a href="#" onclick="showTab('addProduct')">Add Product</a></li>
        </ul>
    </div>

    <div class="content">
        <!-- Products Tab -->
        <div id="products" class="tab-content active">
            <h2>Manage Products</h2>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTable">
                        <!-- Products will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Orders Tab -->
        <div id="orders" class="tab-content">
            <h2>Manage Orders</h2>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTable">
                        <!-- Orders will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Product Tab -->
        <div id="addProduct" class="tab-content">
            <h2>Add New Product</h2>
            <form id="addProductForm" enctype="multipart/form-data" style="max-width: 500px;">
                <div class="form-group">
                    <label>Product Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Category:</label>
                    <input type="text" name="category" required>
                </div>
                <div class="form-group">
                    <label>Product Image:</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
        }

        // Load products
        async function loadProducts() {
            try {
                const response = await fetch('../api/get_products.php');
                const products = await response.json();
                
                const table = document.getElementById('productsTable');
                table.innerHTML = '';
                
                products.forEach(product => {
                    const row = `
                        <tr>
                            <td>${product.id}</td>
                            <td>${product.name}</td>
                            <td>$${product.price}</td>
                            <td>${product.category}</td>
                            <td>
                                <button class="btn btn-danger" onclick="deleteProduct(${product.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                    table.innerHTML += row;
                });
            } catch (error) {
                console.error('Error loading products:', error);
            }
        }

        // Load orders
        async function loadOrders() {
            try {
                const response = await fetch('../api/get_orders.php');
                const orders = await response.json();
                
                const table = document.getElementById('ordersTable');
                table.innerHTML = '';
                
                orders.forEach(order => {
                    const orderDetails = JSON.parse(order.order_details);
                    const row = `
                        <tr>
                            <td>#${order.id}</td>
                            <td>${order.customer_name}</td>
                            <td>${order.customer_email}</td>
                            <td>$${order.total_amount}</td>
                            <td>
                                <select onchange="updateOrderStatus(${order.id}, this.value)">
                                    <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                                    <option value="confirmed" ${order.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                                    <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Completed</option>
                                    <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                                </select>
                            </td>
                            <td>
                                <select onchange="updatePaymentStatus(${order.id}, this.value)">
                                    <option value="pending" ${order.payment_status === 'pending' ? 'selected' : ''}>Pending</option>
                                    <option value="paid" ${order.payment_status === 'paid' ? 'selected' : ''}>Paid</option>
                                </select>
                            </td>
                            <td>${new Date(order.created_at).toLocaleDateString()}</td>
                            <td>
                                <button class="btn btn-primary" onclick="viewOrderDetails(${order.id})">View</button>
                            </td>
                        </tr>
                    `;
                    table.innerHTML += row;
                });
            } catch (error) {
                console.error('Error loading orders:', error);
            }
        }

        // Add product
        document.getElementById('addProductForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../api/add_product.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Product added successfully!');
                    this.reset();
                    loadProducts();
                } else {
                    alert('Error adding product: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error adding product. Please try again.');
            }
        });

        // Delete product
        async function deleteProduct(productId) {
            if (confirm('Are you sure you want to delete this product?')) {
                try {
                    const response = await fetch(`../api/delete_product.php?id=${productId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        alert('Product deleted successfully!');
                        loadProducts();
                    } else {
                        alert('Error deleting product: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error deleting product. Please try again.');
                }
            }
        }

        // Update order status
        async function updateOrderStatus(orderId, status) {
            try {
                const response = await fetch('../api/update_order_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ order_id: orderId, status: status })
                });
                
                const result = await response.json();
                
                if (!result.success) {
                    alert('Error updating order status');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating order status');
            }
        }

        // Update payment status
        async function updatePaymentStatus(orderId, paymentStatus) {
            try {
                const response = await fetch('../api/update_payment_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ order_id: orderId, payment_status: paymentStatus })
                });
                
                const result = await response.json();
                
                if (!result.success) {
                    alert('Error updating payment status');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating payment status');
            }
        }

        // View order details
        function viewOrderDetails(orderId) {
            alert('Order details for order #' + orderId);
            // You can implement a modal to show detailed order information
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadOrders();
        });
    </script>
</body>
</html>