<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Admin Dashboard'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <style>
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Montserrat', sans-serif;
    line-height: 1.6;
    color: #282c3f;
    background-color: #ffffff;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

header {
    background-color: #ff3f6c;
    color: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 4px;
}

header h1 {
    margin: 0;
    font-weight: 700;
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 4px;
}

.alert-success {
    background-color: #e7f4ea;
    color: #3c763d;
    border: 1px solid #d1e7cc;
}

.alert-danger {
    background-color: #fbeaea;
    color: #a94442;
    border: 1px solid #f1c2c0;
}

.tabs {
    display: flex;
    margin-bottom: 20px;
    border-bottom: 1px solid #eaeaec;
}

.tab-btn {
    padding: 10px 20px;
    background-color: #f9f9f9;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    color: #535766;
    transition: background-color 0.3s;
}

.tab-btn.active {
    background-color: #ff3f6c;
    color: white;
}

.tab-content {
    display: none;
    padding: 20px;
    background-color: white;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.tab-content.active {
    display: block;
}

.btn {
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #ff3f6c;
    color: white;
}

.btn-danger {
    background-color: #e53935;
    color: white;
}

.btn-secondary {
    background-color: #20bd99;
    color: white;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #535766;
}

.form-control {
    width: 100%;
    padding: 8px;
    border: 1px solid #eaeaec;
    border-radius: 4px;
    font-size: 14px;
}

textarea.form-control {
    min-height: 100px;
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 1000;
    overflow-y: auto;
}

.modal-content {
    background-color: #fff;
    margin: 30px auto;
    padding: 20px;
    border-radius: 5px;
    width: 80%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

body.modal-open {
    overflow: hidden;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #ff3f6c;
}

.modal-header {
    padding-bottom: 10px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eaeaec;
}

.modal-footer {
    padding-top: 10px;
    margin-top: 20px;
    border-top: 1px solid #eaeaec;
    text-align: right;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th, table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #eaeaec;
}

table th {
    background-color: #f9f9f9;
    font-weight: 600;
    color: #282c3f;
}

.thumbnail {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 4px;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.preview-image {
    max-width: 100%;
    max-height: 200px;
    margin-top: 10px;
    display: none;
    border-radius: 4px;
}

.tab-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

/* Updated order management box and status colors */
.order-management-box {
    background-color: #f9f9f9;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.order-status-pending {
    color: #ff9800; /* Orange for pending */
    font-weight: bold;
}

.order-status-processing {
    color: #2196f3; /* Blue for processing */
    font-weight: bold;
}

.order-status-shipped {
    color: #4caf50; /* Green for shipped */
    font-weight: bold;
}

.order-status-all {
    color: #535766; /* Grey for all orders */
    font-weight: bold;
}
.card.bg-warning.text-white {
    background-color: #ffab00; /* Myntra-inspired warm orange */
    color: #ffffff;
    border-radius: 16px; /* Increased border radius */
}

.card.bg-info.text-white {
    background-color: #ff3f6c; /* Myntra primary pink */
    color: #ffffff;
    border-radius: 16px; /* Increased border radius */
}

.card.bg-primary.text-white {
    background-color: #536dfe; /* Myntra-inspired blue */
    color: #ffffff;
    border-radius: 16px; /* Increased border radius */
}

.card.bg-success.text-white {
    background-color: #20bd99; /* Myntra-inspired green */
    color: #ffffff;
    border-radius: 16px; /* Increased border radius */
}
.bg-info {
    --bs-bg-opacity: 1;
    background-color: rgb(233 20 115) !important;
}
.bg-primary {
    --bs-bg-opacity: 1;
    background-color: darkorange !important;
}
.bg-warning {
    --bs-bg-opacity: 1;
    background-color: darkorange !important;
 
}
.bg-success {
    --bs-bg-opacity: 1;
    background-color: rgb(233 20 115) !important;
}
.btn-info {
    background-color: #ff9800; /* Orange color */
    color: #ffffff; /* White text for strong contrast */
    border: none;
    font-weight: 600;
    transition: background 0.2s, color 0.2s;
}

.btn-info:hover {
    background-color: #ff8a00; /* Darker orange color on hover */
    color: #ffffff; /* White text for strong contrast */
}
.btn-secondary {
    background: transparent;
    border: 2px solid #ff9800; /* Orange border */
    color: #ff9800; /* Orange text */
}

.btn-secondary:hover {
    background: #ff9800; /* Orange background on hover */
    color: #ffffff; /* White text for strong contrast */
}

.btn-danger {
    background: #ff9800; /* Orange background */
    color: #ffffff; /* White text for strong contrast */
    border: none;
    font-weight: 600;
    transition: background 0.2s, color 0.2s;
}

.btn-danger:hover {
    background: #ff8a00; /* Darker orange background on hover */
    color: #ffffff; /* White text for strong contrast */
}
    </style>
</head>

<body>
    <header>
        <div class="container">
            <h1>ShopEase Admin</h1>
        </div>
    </header>
    
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Management</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Pending Orders</h5>
                                <p class="card-text display-4"><?= $pendingOrdersCount ?? 0 ?></p>
                                <a href="/admin/orders/pending" class="btn btn-light btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Processing</h5>
                                <p class="card-text display-4"><?= $processingOrdersCount ?? 0 ?></p>
                                <a href="/admin/orders/processing" class="btn btn-light btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Shipped</h5>
                                <p class="card-text display-4"><?= $shippedOrdersCount ?? 0 ?></p>
                                <a href="/admin/orders/shipped" class="btn btn-light btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">All Orders</h5>
                                <p class="card-text display-4"><?= $totalOrdersCount ?? 0 ?></p>
                                <a href="/admin/orders" class="btn btn-light btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h6 class="mt-4">Recent Orders</h6>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentOrders)): ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td>#<?= $order['id']; ?></td>
                                        <td><?= date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td><?= htmlspecialchars($order['UserFirstName'] . ' ' . $order['UserLastName']); ?></td>
                                        <td>$<?= number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <?php if ($order['status'] === 'pending'): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php elseif ($order['status'] === 'processing'): ?>
                                                <span class="badge bg-info">Processing</span>
                                            <?php elseif ($order['status'] === 'shipped'): ?>
                                                <span class="badge bg-primary">Shipped</span>
                                            <?php elseif ($order['status'] === 'delivered'): ?>
                                                <span class="badge bg-success">Delivered</span>
                                            <?php elseif ($order['status'] === 'cancelled'): ?>
                                                <span class="badge bg-danger">Cancelled</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= ucfirst($order['status']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="/admin/orders/<?= $order['id']; ?>" class="btn btn-sm btn-info">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No recent orders</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab-btn active" data-tab="categories">Categories</button>
            <button class="tab-btn" data-tab="products">Products</button>
        </div>
        
        <!-- Categories Tab -->
        <div id="categories-tab" class="tab-content active">
            <div class="tab-header">
                <h2>Manage Categories</h2>
                <button id="add-category-btn" class="btn btn-primary">Add New Category</button>
            </div>
            
            <table id="categories-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($categories) && is_array($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo $category['CategoryID']; ?></td>
                                <td>
                                    <?php if (!empty($category['CategoryImage'])): ?>
                                        <img src="<?php echo $mediaService->getFileUrl($category['CategoryImage']); ?>" 
                                             alt="<?php echo htmlspecialchars($category['CategoryName']); ?>" 
                                             class="thumbnail">
                                    <?php else: ?>
                                        <img src="/assets/images/placeholder.jpg" alt="No image" class="thumbnail">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($category['CategoryName']); ?></td>
                                <td><?php echo htmlspecialchars(substr($category['CategoryDescription'] ?? '', 0, 100)); ?></td>
                                <td class="action-buttons">
                                    <button class="btn btn-secondary edit-category-btn" 
                                            data-id="<?php echo $category['CategoryID']; ?>"
                                            data-name="<?php echo htmlspecialchars($category['CategoryName']); ?>"
                                            data-description="<?php echo htmlspecialchars($category['CategoryDescription'] ?? ''); ?>"
                                            data-image="<?php echo htmlspecialchars($category['CategoryImage'] ?? ''); ?>">
                                        Edit
                                    </button>
                                    <button class="btn btn-danger delete-category-btn" 
                                            data-id="<?php echo $category['CategoryID']; ?>"
                                            data-name="<?php echo htmlspecialchars($category['CategoryName']); ?>">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No categories found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Products Tab -->
        <div id="products-tab" class="tab-content">
            <div class="tab-header">
                <h2>Manage Products</h2>
                <button id="add-product-btn" class="btn btn-primary">Add New Product</button>
            </div>
            
            <table id="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['ProductID']; ?></td>
                            <td>
                                <?php if (!empty($product['ProductImage'])): ?>
                                    <img src="<?php echo $mediaService->getFileUrl($product['ProductImage']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['ProductName']); ?>" 
                                         class="thumbnail">
                                <?php else: ?>
                                    <img src="/assets/images/product-placeholder.jpg" alt="No image" class="thumbnail">
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['ProductName']); ?></td>
                            <td><?php echo htmlspecialchars($product['CategoryName'] ?? 'Uncategorized'); ?></td>
                            <td>
                                <?php if (!empty($product['ProductSalePrice'])): ?>
                                    <span style="text-decoration: line-through; color: #999;">$<?php echo number_format($product['ProductPrice'], 2); ?></span>
                                    <span style="color: #e53935;">$<?php echo number_format($product['ProductSalePrice'], 2); ?></span>
                                <?php else: ?>
                                    $<?php echo number_format($product['ProductPrice'], 2); ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $product['ProductStock']; ?></td>
                            <td><?php echo $product['ProductLive'] ? 'Active' : 'Inactive'; ?></td>
                            <td class="action-buttons">
                                <button class="btn btn-secondary edit-product-btn" 
                                        data-id="<?php echo $product['ProductID']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['ProductName']); ?>"
                                        data-description="<?php echo htmlspecialchars($product['ProductDescription'] ?? ''); ?>"
                                        data-price="<?php echo $product['ProductPrice']; ?>"
                                        data-sale-price="<?php echo $product['ProductSalePrice'] ?? ''; ?>"
                                        data-category-id="<?php echo $product['ProductCategoryID'] ?? ''; ?>"
                                        data-sku="<?php echo htmlspecialchars($product['ProductSKU'] ?? ''); ?>"
                                        data-stock="<?php echo $product['ProductStock']; ?>"
                                        data-active="<?php echo $product['ProductLive']; ?>"
                                        data-image="<?php echo htmlspecialchars($product['ProductImage'] ?? ''); ?>">
                                    Edit
                                </button>
                                <button class="btn btn-danger delete-product-btn" 
                                        data-id="<?php echo $product['ProductID']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['ProductName']); ?>">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center;">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Category Modal -->
    <div id="category-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-header">
                <h2 id="category-modal-title">Add New Category</h2>
            </div>
            <form id="category-form" action="/admin/save-category" method="post" enctype="multipart/form-data">
                <input type="hidden" id="category-id" name="category_id">
                
                <div class="form-group">
                    <label for="category-name">Category Name</label>
                    <input type="text" id="category-name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="category-description">Description</label>
                    <textarea id="category-description" name="description" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="category-image">Image</label>
                    <input type="file" id="category-image" name="image" class="form-control" accept="image/*">
                    <small>Recommended size: 800x600 pixels</small>
                </div>
                
                <div id="category-image-preview-container">
                    <img id="category-image-preview" class="preview-image" src="" alt="Category image preview">
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" id="cancel-category">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Product Modal -->
    <div id="product-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-header">
                <h2 id="product-modal-title">Add New Product</h2>
            </div>
            <form id="product-form" action="/admin/save-product" method="post" enctype="multipart/form-data">
                <input type="hidden" id="product-id" name="product_id">
                
                <div class="form-group">
                    <label for="product-name">Product Name</label>
                    <input type="text" id="product-name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="product-category">Category</label>
                    <select id="product-category" name="category_id" class="form-control">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['CategoryID']; ?>">
                                <?php echo htmlspecialchars($category['CategoryName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="product-description">Description</label>
                    <textarea id="product-description" name="description" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="product-price">Price ($)</label>
                    <input type="number" id="product-price" name="price" class="form-control" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="product-sale-price">Sale Price ($) (optional)</label>
                    <input type="number" id="product-sale-price" name="sale_price" class="form-control" step="0.01" min="0">
                </div>
                
                <div class="form-group">
                    <label for="product-sku">SKU</label>
                    <input type="text" id="product-sku" name="sku" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="product-stock">Stock Quantity</label>
                    <input type="number" id="product-stock" name="stock" class="form-control" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label for="product-active">Status</label>
                   <select id="product-active" name="is_active" class="form-control">
                       <option value="1" <?php echo ($product['ProductLive'] == 1) ? 'selected' : ''; ?>>Active</option>
                       <option value="0" <?php echo ($product['ProductLive'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                   </select>
                </div>
                
                <div class="form-group">
                    <label for="product-image">Product Image</label>
                    <input type="file" id="product-image" name="image" class="form-control" accept="image/*">
                    <small>Recommended size: 800x800 pixels</small>
                </div>
                
                <div id="product-image-preview-container">
                    <img id="product-image-preview" class="preview-image" src="" alt="Product image preview">
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn" id="cancel-product">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                // Add active class to clicked tab
                this.classList.add('active');
                document.getElementById(this.dataset.tab + '-tab').classList.add('active');
            });
        });
        
        // Category modal
        const categoryModal = document.getElementById('category-modal');
        const addCategoryBtn = document.getElementById('add-category-btn');
        const cancelCategoryBtn = document.getElementById('cancel-category');
        const categoryForm = document.getElementById('category-form');
        const categoryModalTitle = document.getElementById('category-modal-title');
        const categoryId = document.getElementById('category-id');
        const categoryName = document.getElementById('category-name');
        const categoryDescription = document.getElementById('category-description');
        const categoryImage = document.getElementById('category-image');
        const categoryImagePreview = document.getElementById('category-image-preview');
        
        // Show category modal for adding
        addCategoryBtn.addEventListener('click', function() {
            categoryModalTitle.textContent = 'Add New Category';
            categoryForm.reset();
            categoryId.value = '';
            categoryImagePreview.style.display = 'none';
            categoryModal.style.display = 'block';
            toggleBodyScrolling(true);
        });
        
        // Show category modal for editing
        document.querySelectorAll('.edit-category-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;
                const image = this.dataset.image;
                
                categoryModalTitle.textContent = 'Edit Category';
                categoryId.value = id;
                categoryName.value = name;
                categoryDescription.value = description;
                
                if (image) {
                    categoryImagePreview.src = '<?php echo $mediaService->getFileUrl(); ?>' + image;
                    categoryImagePreview.style.display = 'block';
                } else {
                    categoryImagePreview.style.display = 'none';
                }
                
                categoryModal.style.display = 'block';
                toggleBodyScrolling(true);
            });
        });
        
        // Close category modal
        cancelCategoryBtn.addEventListener('click', function() {
            categoryModal.style.display = 'none';
            toggleBodyScrolling(false);
        });
        
        document.querySelectorAll('.close').forEach(closeBtn => {
            closeBtn.addEventListener('click', function() {
                categoryModal.style.display = 'none';
                productModal.style.display = 'none';
                toggleBodyScrolling(false);
            });
        });
        
        // Preview category image
        categoryImage.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    categoryImagePreview.src = e.target.result;
                    categoryImagePreview.style.display = 'block';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Delete category confirmation
        document.querySelectorAll('.delete-category-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                
                if (confirm(`Are you sure you want to delete the category "${name}"?`)) {
                    window.location.href = `/admin/delete-category/${id}`;
                }
            });
        });
        
        // Product modal
        const productModal = document.getElementById('product-modal');
        const addProductBtn = document.getElementById('add-product-btn');
        const cancelProductBtn = document.getElementById('cancel-product');
        const productForm = document.getElementById('product-form');
        const productModalTitle = document.getElementById('product-modal-title');
        const productId = document.getElementById('product-id');
        const productName = document.getElementById('product-name');
        const productCategory = document.getElementById('product-category');
        const productDescription = document.getElementById('product-description');
        const productPrice = document.getElementById('product-price');
        const productSalePrice = document.getElementById('product-sale-price');
        const productSku = document.getElementById('product-sku');
        const productStock = document.getElementById('product-stock');
        const productActive = document.getElementById('product-active');
        const productImage = document.getElementById('product-image');
        const productImagePreview = document.getElementById('product-image-preview');
        
        // Show product modal for adding
        addProductBtn.addEventListener('click', function() {
            productModalTitle.textContent = 'Add New Product';
            productForm.reset();
            productId.value = '';
            productImagePreview.style.display = 'none';
            productModal.style.display = 'block';
            toggleBodyScrolling(true);
        });
        
        // Show product modal for editing
        document.querySelectorAll('.edit-product-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;
                const price = this.dataset.price;
                const salePrice = this.dataset.salePrice;
                const categoryId = this.dataset.categoryId;
                const sku = this.dataset.sku;
                const stock = this.dataset.stock;
                const active = this.dataset.active;
                const image = this.dataset.image;
                
                productModalTitle.textContent = 'Edit Product';
                productId.value = id;
                productName.value = name;
                productDescription.value = description;
                productPrice.value = price;
                productSalePrice.value = salePrice;
                productCategory.value = categoryId;
                productSku.value = sku;
                productStock.value = stock;
                productActive.value = active;
                
                if (image) {
                    productImagePreview.src = '<?php echo $mediaService->getFileUrl(); ?>' + image;
                    productImagePreview.style.display = 'block';
                } else {
                    productImagePreview.style.display = 'none';
                }
                
                productModal.style.display = 'block';
                toggleBodyScrolling(true);
            });
        });
        
        // Close product modal
        cancelProductBtn.addEventListener('click', function() {
            productModal.style.display = 'none';
            toggleBodyScrolling(false);
        });
        
        // Preview product image
        productImage.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    productImagePreview.src = e.target.result;
                    productImagePreview.style.display = 'block';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Delete product confirmation
        document.querySelectorAll('.delete-product-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                
                if (confirm(`Are you sure you want to delete the product "${name}"?`)) {
                    window.location.href = `/admin/delete-product/${id}`;
                }
            });
        });

        // Handle body scrolling when modal is open
        function toggleBodyScrolling(isModalOpen) {
            if (isModalOpen) {
                document.body.classList.add('modal-open');
            } else {
                document.body.classList.remove('modal-open');
            }
        }
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === categoryModal) {
                categoryModal.style.display = 'none';
                toggleBodyScrolling(false);
            }
            if (event.target === productModal) {
                productModal.style.display = 'none';
                toggleBodyScrolling(false);
            }
        });
    </script>
</body>
</html>