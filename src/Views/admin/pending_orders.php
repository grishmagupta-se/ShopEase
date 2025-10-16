<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Pending Orders</h1>
        <a href="/admin" class="btn btn-secondary">Back to Dashboard</a>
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
    
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="/admin/orders/pending">Pending</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/orders/processing">Processing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/orders/shipped">Shipped</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/orders">All Orders</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <?php if (empty($orders)): ?>
                <div class="alert alert-info">
                    No pending orders found.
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
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/admin/orders/<?= $order['id']; ?>" class="btn btn-info">View</a>
                                            <form action="/admin/orders/update-status" method="post" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                                <input type="hidden" name="status" value="processing">
                                                <button type="submit" class="btn btn-success">Accept</button>
                                            </form>
                                            <form action="/admin/orders/update-status" method="post" class="d-inline">
                                                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="btn btn-danger">Reject</button>
                                            </form>
                                        </div>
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