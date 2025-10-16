

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>All Orders</h1>
        <a href="/admin" class="btn btn-secondary">Back to Dashboard</a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item">
                    <a class="nav-link <?= isset($status) && $status === 'pending' ? 'active' : ''; ?>" href="/admin/orders/pending">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isset($status) && $status === 'processing' ? 'active' : ''; ?>" href="/admin/orders/processing">Processing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isset($status) && $status === 'shipped' ? 'active' : ''; ?>" href="/admin/orders/shipped">Shipped</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= !isset($status) ? 'active' : ''; ?>" href="/admin/orders">All Orders</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <?php if (empty($orders)): ?>
                <div class="alert alert-info">
                    No orders found.
                </div>
            <?php else: ?>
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
                            <?php foreach ($orders as $order): ?>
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
                                        
                                      
                                        
                                        <?php if ($order['status'] !== 'cancelled' && $order['status'] !== 'delivered'): ?>
                                            <a href="/admin/orders/<?= $order['id']; ?>/cancel" class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to cancel this order?');">Cancel</a>
                                        <?php endif; ?>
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
