<?php include __DIR__ . '/responsive-styles.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3 account-sidebar">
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
        
        <div class="col-md-9 account-content">
            <div class="card">
                <div class="card-header">
                    <h5>My Orders</h5>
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
                    
                    <?php if (empty($orders)): ?>
                        <div class="alert alert-info">
                            You haven't placed any orders yet.
                        </div>
                        <a href="/" class="btn btn-primary">Start Shopping</a>
                    <?php else: ?>
                        <!-- Mobile Order Cards (visible on small screens) -->
                        <div class="d-md-none">
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <div class="order-number">Order #<?= $order['id'] ?? 'N/A'; ?></div>
                                        <div class="order-date"><?= isset($order['created_at']) ? date('M d, Y', strtotime($order['created_at'])) : 'N/A'; ?></div>
                                    </div>
                                    
                                    <div class="order-status">
                                        <?php if (isset($order['status'])): ?>
                                            <?php if ($order['status'] === 'shipped'): ?>
                                                <span class="badge bg-success">Shipped</span>
                                            <?php elseif ($order['status'] === 'processing'): ?>
                                                <span class="badge bg-warning">Processing</span>
                                            <?php elseif ($order['status'] === 'delivered'): ?>
                                                <span class="badge bg-primary">Delivered</span>
                                            <?php elseif ($order['status'] === 'cancelled'): ?>
                                                <span class="badge bg-danger">Cancelled</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= ucfirst($order['status']); ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Processing</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-total">
                                        <span>Total:</span>
                                        <span>$<?= isset($order['total_amount']) ? number_format($order['total_amount'], 2) : '0.00'; ?></span>
                                    </div>
                                    <div class="order-actions">
                                        <a href="/account/orders/<?= $order['id'] ?? '0'; ?>" class="btn btn-sm btn-info">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Desktop Table (hidden on small screens) -->
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?= $order['id'] ?? 'N/A'; ?></td>
                                            <td><?= isset($order['created_at']) ? date('M d, Y', strtotime($order['created_at'])) : 'N/A'; ?></td>
                                            <td>$<?= isset($order['total_amount']) ? number_format($order['total_amount'], 2) : '0.00'; ?></td>
                                            <td>
                                                <?php if (isset($order['status'])): ?>
                                                    <?php if ($order['status'] === 'shipped'): ?>
                                                        <span class="badge bg-success">Shipped</span>
                                                    <?php elseif ($order['status'] === 'processing'): ?>
                                                        <span class="badge bg-warning">Processing</span>
                                                    <?php elseif ($order['status'] === 'delivered'): ?>
                                                        <span class="badge bg-primary">Delivered</span>
                                                    <?php elseif ($order['status'] === 'cancelled'): ?>
                                                        <span class="badge bg-danger">Cancelled</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary"><?= ucfirst($order['status']); ?></span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Processing</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="/account/orders/<?= $order['id'] ?? '0'; ?>" class="btn btn-sm btn-info">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    


.badge.bg-success {
    background-color: #f857a6 !important; /* Vibrant pink for success */
    color: white;
    font-weight: 700;
}

.badge.bg-warning {
    background-color: #ff8c00 !important; /* Bright orange for warning */
    color: white;
    font-weight: 700;
}

.badge.bg-primary {
    background-color: #ff5858 !important; /* Red-pink for primary */
    color: white;
    font-weight: 700;
}

.badge.bg-danger {
    background-color: #ac0a25ff !important; /* Strong reddish pink for danger */
    color: white;
    font-weight: 700;
}

.order-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(248,87,166,0.25);
    margin-bottom: 20px;
    padding: 20px;
    font-family: 'Montserrat', sans-serif;
    color: #29303e;
}

.order-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-weight: 600;
    font-size: 1.1rem;
    color: #e72744;
}

.order-number {
    font-weight: 700;
    color: #f857a6;
}

.order-date {
    color: #7a7a7a;
    font-size: 14px;
}

.order-status {
    margin-bottom: 12px;
    font-weight: 600;
    color: #ff5858;
    text-transform: uppercase;
}

.order-total {
    display: flex;
    justify-content: space-between;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #ffd4db;
    color: #29303e;
}

.order-actions {
    display: flex;
    justify-content: flex-end;
}

.order-actions button {
    background: linear-gradient(90deg, #f857a6 0%, #ff5858 100%);
    border: none;
    color: white;
    padding: 10px 18px;
    border-radius: 30px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 5px 14px rgba(248,87,166,0.6);
    transition: background 0.3s ease, transform 0.2s ease;
    font-size: 0.9rem;
}

.order-actions button:hover {
    background: linear-gradient(90deg, #ff5858 0%, #f857a6 100%);
    transform: translateY(-3px);
}
 .account-sidebar .card {
  background: #fff; /* Light panel */
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(248,87,166,0.2);
  border: none;
}

.account-sidebar .card-header {
  font-weight: 700;
  color: #2c2c2c;
  padding: 1rem 15px;
  border-bottom: 1px solid #eee;
  font-size: 1.1rem;
}

.account-menu {
  padding-left: 0;
  margin-bottom: 0;
}

.account-menu-item.list-group-item {
  background: #fff;
  border: 1px solid transparent;
  border-radius: 10px;
  margin: 8px 15px;
  font-weight: 600;
  color: #666;
  padding: 12px 20px;
  transition: all 0.3s ease;
}

.account-menu-item.list-group-item.active {
  background: linear-gradient(90deg, #f857a6, #ff5858); /* Pink-red gradient */
  color: white !important;
  box-shadow: 0 4px 15px rgba(248,87,166,0.6);
  font-weight: 700;
  border: none;
}

.account-menu-item.list-group-item:hover:not(.active) {
  background: #fdefef;
  color: #e72744;
  cursor: pointer;
}

.account-menu-item.list-group-item a {
  color: inherit;
  text-decoration: none;
}
</style>

