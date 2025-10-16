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
                        <li class="account-menu-item list-group-item active">
                            <a href="/account">Dashboard</a>
                        </li>
                        <li class="account-menu-item list-group-item">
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
                    <h5>Account Dashboard</h5>
                </div>
                <div class="card-body">
                    <div class="account-dashboard">
                        <div class="account-info">
                            <h3>Account Information</h3>
                            <div class="info-box">
                                <div class="info-item">
                                    <span class="label">Name:</span>
                                    <span class="value"><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="label">Email:</span>
                                    <span class="value"><?= htmlspecialchars($user['email']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="label">Member Since:</span>
                                    <span class="value"><?= date('F j, Y', strtotime($user['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="account-actions">
                            <h3>Quick Actions</h3>
                            <div class="action-buttons">
                                <a href="/account/addresses" class="btn btn-secondary">Manage Addresses</a>
                                <a href="/account/orders" class="btn btn-info">My Orders</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($recentOrders)): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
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
                                    <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td data-label="Order #">#<?= $order['id'] ?></td>
                                            <td data-label="Date"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                            <td data-label="Amount">$<?= number_format($order['total_amount'], 2) ?></td>
                                            <td data-label="Status">
                                                <span class="badge bg-<?= getStatusColor($order['status']) ?>">
                                                    <?= ucfirst($order['status']) ?>
                                                </span>
                                            </td>
                                            <td data-label="Actions">
                                                <a href="/account/orders/<?= $order['id'] ?>" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="/account/orders" class="btn btn-outline-primary">View All Orders</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<style>
/* Myntra-Inspired UI for Account Dashboard (Light and Vibrant) */

:root {
    --primary-color: #e72744;  /* Myntra vibrant red */
    --secondary-color: #f857a6; /* Pink gradient start */
    --secondary-color-light: #ff5858; /* Pink gradient end */
    --text-color: #29303e;
    --background-color: #fff;
    --border-radius: 12px;
    --box-shadow: 0 4px 15px rgba(248, 87, 166, 0.15);
}

body {
    background-color: var(--background-color);
    color: var(--text-color);
    font-family: 'Montserrat', sans-serif;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 1rem;
}

.card {
    background: #fff;
    box-shadow: var(--box-shadow);
    border-radius: var(--border-radius);
    border: none;
    margin-bottom: 1.5rem;
}

.card-header {
    background: transparent;
    border-bottom: none;
    padding: 1rem 1.5rem;
    font-weight: 700;
    font-size: 1.25rem;
    color: var(--primary-color);
}

.account-sidebar .card {
    background: #fff0f2;
    color: var(--primary-color);
    border: 1.5px solid var(--secondary-color);
}

.account-menu-item.list-group-item {
    border: none;
    padding: 1rem 1.5rem;
    font-weight: 600;
    color: #666;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s, color 0.3s;
    margin-bottom: 0.3rem;
}

.account-menu-item.list-group-item.active,
.account-menu-item.list-group-item:hover {
    background: linear-gradient(90deg, var(--secondary-color), var(--secondary-color-light));
    color: white;
    box-shadow: 0 0 10px var(--secondary-color);
    font-weight: 700;
}

.account-menu-item.list-group-item a {
    color: inherit;
    text-decoration: none;
}

.account-content h3, .account-content h5 {
    color: var(--primary-color);
    font-weight: 700;
}

.info-box {
    background: #fff0f2;
    border-radius: var(--border-radius);
    padding: 20px;
    box-shadow: var(--box-shadow);
    color: var(--text-color);
}

.info-item {
    display: flex;
    margin-bottom: 10px;
}

.info-item .label {
    font-weight: 700;
    color: var(--primary-color);
    min-width: 130px;
}

.info-item .value {
    color: var(--text-color);
}

.action-buttons a {
    padding: 10px 24px;
    border-radius: 8px;
    font-weight: 700;
    text-transform: uppercase;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(248, 87, 166, 0.55);
    transition: background 0.3s ease, transform 0.2s ease;
}

.action-buttons a.btn-secondary {
    background-color: #ebebeb;
    color: #555;
}

.action-buttons a.btn-info {
    background: linear-gradient(90deg, var(--secondary-color), var(--secondary-color-light));
    color: white;
}

.action-buttons a.btn-info:hover {
    background: linear-gradient(90deg, var(--secondary-color-light), var(--secondary-color));
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(248, 87, 166, 0.7);
}

.table {
    width: 100%;
    border-collapse: collapse;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    background: #fff;
    color: var(--text-color);
}

.table thead {
    background: linear-gradient(90deg, var(--secondary-color), var(--secondary-color-light));
    color: white;
    font-weight: 700;
}

.table thead th {
    padding: 14px 20px;
}

.table tbody tr {
    border-bottom: 1px solid #ffd4db;
    transition: background-color 0.3s ease;
}

.table tbody tr:nth-child(even) {
    background: #fff0f2;
}

.table tbody tr:hover {
    background: linear-gradient(90deg, #ffb0b7, #ff8585);
    color: white;
    cursor: pointer;
}

.badge {
    padding: 6px 14px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
}

.badge.bg-warning { background-color: #f9a825; color: white; }
.badge.bg-info { background-color: #2196f3; color: white; }
.badge.bg-primary { background-color: #e53935; color: white; }
.badge.bg-success { background-color: #43a047; color: white; }
.badge.bg-danger { background-color: #d32f2f; color: white; }
.badge.bg-secondary { background-color: #9e9e9e; color: white; }

.btn-info {
    border: none;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, var(--secondary-color), var(--secondary-color-light));
    box-shadow: 0 4px 15px rgba(248, 87, 166, 0.6);
    padding: 8px 16px;
    border-radius: 24px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    font-size: 0.875rem;
    text-transform: uppercase;
}

.btn-info:hover {
    background: linear-gradient(90deg, var(--secondary-color-light), var(--secondary-color));
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(248, 87, 166, 0.8);
}

@media (max-width: 768px) {
    .account-dashboard, .account-actions {
        flex-direction: column;
    }
    .action-buttons {
        flex-direction: column;
        gap: 12px;
    }
    .account-sidebar {
        margin-bottom: 1.5rem;
    }
}
</style>

<?php
// Helper function to get appropriate status color
function getStatusColor($status) {
    switch ($status) {
        case 'pending':
            return 'warning';
        case 'processing':
            return 'info';
        case 'shipped':
            return 'primary';
        case 'delivered':
            return 'success';
        case 'cancelled':
            return 'danger';
        default:
            return 'secondary';
    }
}
?>