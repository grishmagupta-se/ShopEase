
<div class="container my-5">
    <div class="row">
        <div class="col-md-3 d-none d-md-block">
            <div class="card">
                <div class="card-header">
                    <h5>My Account</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="account-menu list-group list-group-flush">
                        <li class="account-menu-item list-group-item">
                            <a href="/account">Dashboard</a>
                        </li>
                        <li class="account-menu-item list-group-item active">
                            <a href="/account/orders">My Orders</a>
                        </li>
                        <li class="account-menu-item list-group-item">
                            <a href="/account/addresses">Addresses</a>
                        </li>
                       
                        <li class="account-menu-item list-group-item">
                            <a href="/logout">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-2 mb-md-0">Order #<?= $order['id']; ?> Details</h5>
                    <div class="d-flex align-items-center">
                        <a href="/account/orders" class="btn btn-sm btn-outline-secondary me-2">Back to Orders</a>
                        <span class="badge <?php 
                            if ($order['status'] === 'pending') echo 'bg-warning';
                            elseif ($order['status'] === 'processing') echo 'bg-info';
                            elseif ($order['status'] === 'shipped') echo 'bg-primary';
                            elseif ($order['status'] === 'delivered') echo 'bg-success';
                            elseif ($order['status'] === 'cancelled') echo 'bg-danger';
                            else echo 'bg-secondary';
                        ?>">
                            <?= ucfirst($order['status']); ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['success']; ?>
                            <?php unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error']; ?>
                            <?php unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6>Order Information</h6>
                            <p>
                                <strong>Order Date:</strong> <?= date('F j, Y, g:i a', strtotime($order['created_at'])); ?><br>
                                <strong>Order Status:</strong> <?= ucfirst($order['status']); ?><br>
                                <?php if (!empty($order['tracking_number'])): ?>
                                    <strong>Tracking Number:</strong> <?= htmlspecialchars($order['tracking_number']); ?><br>
                                <?php endif; ?>
                                <strong>Payment Method:</strong> <?= ucfirst($order['payment_method'] ?? 'Cash on Delivery'); ?>
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            <p>
                                <?= htmlspecialchars($order['shipping_name']); ?><br>
                                <?= htmlspecialchars($order['shipping_address_line1']); ?><br>
                                <?php if (!empty($order['shipping_address_line2'])): ?>
                                    <?= htmlspecialchars($order['shipping_address_line2']); ?><br>
                                <?php endif; ?>
                                <?= htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_state'] . ' ' . $order['shipping_postcode']); ?><br>
                                <?= htmlspecialchars($order['shipping_country']); ?><br>
                                Phone: <?= htmlspecialchars($order['shipping_phone']); ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if (!empty($order['notes'])): ?>
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6>Order Notes</h6>
                                <p><?= nl2br(htmlspecialchars($order['notes'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <h6>Order Items</h6>
                    
                    <!-- Desktop view (hidden on small screens) -->
                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($item['product_image'])): ?>
                                                <img src="<?= htmlspecialchars($item['product_image']); ?>" alt="<?= htmlspecialchars($item['product_name']); ?>" class="img-thumbnail me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php endif; ?>
                                            <?= htmlspecialchars($item['product_name']); ?>
                                        </td>
                                        <td>$<?= number_format($item['product_price'], 2); ?></td>
                                        <td><?= $item['quantity']; ?></td>
                                        <td>$<?= number_format($item['product_price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td>$<?= number_format($order['total_amount'] - ($order['shipping_cost'] ?? 0) - ($order['tax_amount'] ?? 0), 2); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                    <td>$<?= number_format($order['shipping_cost'] ?? 0, 2); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                    <td>$<?= number_format($order['tax_amount'] ?? 0, 2); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>$<?= number_format($order['total_amount'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Mobile view (visible only on small screens) -->
                    <div class="d-md-none">
                        <?php foreach ($orderItems as $item): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <?php if (!empty($item['product_image'])): ?>
                                            <img src="<?= htmlspecialchars($item['product_image']); ?>" alt="<?= htmlspecialchars($item['product_name']); ?>" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($item['product_name']); ?></h6>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted">Price:</span>
                                                <span>$<?= number_format($item['product_price'], 2); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted">Quantity:</span>
                                                <span><?= $item['quantity']; ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Total:</span>
                                                <span>$<?= number_format($item['product_price'] * $item['quantity'], 2); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span>$<?= number_format($order['total_amount'] - ($order['shipping_cost'] ?? 0) - ($order['tax_amount'] ?? 0), 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping:</span>
                                    <span>$<?= number_format($order['shipping_cost'] ?? 0, 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax:</span>
                                    <span>$<?= number_format($order['tax_amount'] ?? 0, 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total:</span>
                                    <span>$<?= number_format($order['total_amount'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($order['status'] === 'pending'): ?>
                        <div class="mt-4">
                            <form action="/order/cancel" method="post" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <button type="submit" class="btn btn-danger">Cancel Order</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-header .d-flex {
            margin-top: 10px;
            width: 100%;
            justify-content: space-between;
        }
    }
   


</style>
