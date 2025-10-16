<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Order #<?= $order['id']; ?></h1>
        <!-- <a href="/admin/orders" class="btn btn-secondary">Back to Orders</a> -->
    </div>
    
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
    
    <div class="row">
        <div class="col-md-8">
            <!-- Order Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> <?= date('F j, Y', strtotime($order['created_at'])); ?></p>
                            <p><strong>Status:</strong> 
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
                            </p>
                            <p><strong>Total Amount:</strong> $<?= number_format($order['total_amount'], 2); ?></p>
                            <?php if ($order['shipping_cost'] > 0): ?>
                                <p><strong>Shipping:</strong> $<?= number_format($order['shipping_cost'], 2); ?></p>
                            <?php endif; ?>
                            <?php if ($order['tax_amount'] > 0): ?>
                                <p><strong>Tax:</strong> $<?= number_format($order['tax_amount'], 2); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Customer:</strong> <?= htmlspecialchars($order['UserFirstName'] . ' ' . $order['UserLastName']); ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($order['UserEmail']); ?></p>
                            <p><strong>Phone:</strong> <?= htmlspecialchars($order['shipping_phone']); ?></p>
                            <?php if (!empty($order['tracking_number'])): ?>
                                <p><strong>Tracking Number:</strong> <?= htmlspecialchars($order['tracking_number']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Shipping Address -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Shipping Address</h5>
                </div>
                <div class="card-body">
                    <p><?= htmlspecialchars($order['shipping_name']); ?><br>
                    <?= htmlspecialchars($order['shipping_address_line1']); ?><br>
                    <?php if (!empty($order['shipping_address_line2'])): ?>
                        <?= htmlspecialchars($order['shipping_address_line2']); ?><br>
                    <?php endif; ?>
                    <?= htmlspecialchars($order['shipping_city']); ?>, <?= htmlspecialchars($order['shipping_state']); ?> <?= htmlspecialchars($order['shipping_postcode']); ?><br>
                    <?= htmlspecialchars($order['shipping_country']); ?></p>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="card">
                <div class="card-header">
                    <h5>Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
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
                                            <div class="d-flex align-items-center">
                                                <div><?= htmlspecialchars($item['product_name']); ?></div>
                                            </div>
                                        </td>
                                        <td>$<?= number_format($item['product_price'], 2); ?></td>
                                        <td><?= $item['quantity']; ?></td>
                                        <td>$<?= number_format($item['subtotal'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>$<?= number_format($order['total_amount'], 2); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Update Order Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/orders/update-status" method="post">
                        <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                        
                        <div class="form-group mb-3">
                            <label for="status">Order Status:</label>
                            <select name="status" id="status" class="form-control" required>
                                <?php if ($order['status'] === 'pending'): ?>
                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <?php endif; ?>
                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="tracking_number">Tracking Number (optional):</label>
                            <input type="text" name="tracking_number" id="tracking_number" class="form-control" value="<?= htmlspecialchars($order['tracking_number'] ?? ''); ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <?php if ($order['status'] === 'pending'): ?>
                        <div class="d-grid gap-2 mb-3">
                            <form action="/admin/orders/update-status" method="post">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <input type="hidden" name="status" value="processing">
                                <button type="submit" class="btn btn-success btn-block">Accept Order</button>
                            </form>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <form action="/admin/orders/update-status" method="post">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger btn-block">Reject Order</button>
                            </form>
                        </div>
                    <?php elseif ($order['status'] === 'processing'): ?>
                        <div class="d-grid gap-2">
                            <form action="/admin/orders/update-status" method="post">
                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                <input type="hidden" name="status" value="shipped">
                                <div class="mb-3">
                                    <label for="quick_tracking" class="form-label">Tracking Number:</label>
                                    <input type="text" class="form-control" id="quick_tracking" name="tracking_number" value="<?= htmlspecialchars($order['tracking_number'] ?? ''); ?>">
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Mark as Shipped</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
