
<div class="container mt-4">
    <h1>All Orders</h1>
    <?php if (!empty($orders)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['UserFirstName'] . ' ' . $order['UserLastName']) ?></td>
                    <td><?= htmlspecialchars($order['status']) ?></td>
                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                    <td><?= htmlspecialchars($order['total_amount']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
    <a href="/admin" class="btn btn-info">Back to Dashboard</a>
</div>
<style>
/* Myntra-Inspired Light Theme for All Orders Page */
/* Transformed to a clean, vibrant e-commerce style with light background, red/pink accents, subtle shadows, and modern fonts. */

body, .container {
    background: #ffffff; /* Pure white background for bright, clean look */
    color: #29303e; /* Dark gray text for readability */
    font-family: 'Montserrat', sans-serif;
}

h1 {
    color: #e72744; /* Myntra's vibrant red accent */
    font-weight: 700;
    margin-bottom: 20px;
    font-size: 28px;
}

table {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(231,39,68,0.15); /* Subtle red-tinted shadow */
    border: 1px solid #eaeaea;
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    color: #29303e;
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eaeaea;
}

table th {
    background: #ffe1e6; /* Very light pink-red shade for header */
    font-weight: 600;
}

table tr:nth-child(even) {
    background: #fff0f2; /* Light pink tint for alternating rows */
}

table tr:hover {
    background: #ffd4db; /* Darker pink hover for interactivity */
    cursor: pointer;
}

.btn-info {
    border: none;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, #f857a6 0%, #ff5858 100%); /* Myntra-style pink to red gradient */
    box-shadow: 0 4px 15px rgba(248, 87, 166, 0.6);
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-info:hover {
    background: linear-gradient(90deg, #ff5858 0%, #f857a6 100%);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(248, 87, 166, 0.8);
}

@media (max-width: 600px) {
    table th, table td {
        padding: 10px 8px;
        font-size: 14px;
    }
    h1 {
        font-size: 22px;
    }
    .btn-info {
        padding: 8px 14px;
        font-size: 14px;
    }
}

</style>