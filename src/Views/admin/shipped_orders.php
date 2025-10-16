
<div class="container mt-4">
    <h1>Shipped Orders</h1>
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
        <p>No shipped orders found.</p>
    <?php endif; ?>
    <a href="/admin" class="btn btn-info">Back to Dashboard</a>
</div>
<style>


body, .container {
    background:#ffffff !important;
    color: #29303e !important; /* Light text for readability on dark backgrounds */
    font-family: 'Montserrat', sans-serif; /* Modern sans-serif font matching Myntra's UI */
}

h1 {
    color: #e72744; /* Vibrant red accent from Myntra's palette */
    text-shadow: 0 0 8px #e7274466; /* Subtle neon glow without overwhelming */
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 24px;
}

table {
    background: #25274d; /* Muted dark blue for table body, providing contrast */
    border-radius: 12px; /* Rounded corners like Myntra's card designs */
    box-shadow: 0 4px 12px rgba(231,39,68,0.2); /* Soft red glow shadow for depth */
    border: none;
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    color: #f1faee; /* Soft off-white text */
    padding: 12px 16px; /* Spacious padding for a clean, touch-friendly feel */
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.1); /* Subtle separators */
}

table th {
    background: rgba(231,39,68,0.2); /* Translucent red for headers, echoing Myntra's bold accents */
    font-weight: 600;
}

table tr:nth-child(even) {
    background: rgba(231,39,68,0.08); 
}
/* Myntra-Inspired Button Style for .btn-info */
/* Changes from blue to a vibrant pink-orange gradient, inspired by Myntra's bold, energetic color palette (e.g., pinks and reds for accents). */

.btn-info {
    border: none;
    font-weight: 600;
    color: #ffffff; /* White text for high contrast */
    background: linear-gradient(90deg, #f857a6 0%, #ff5858 100%); /* Pink-to-red gradient, Myntra-style warmth */
    box-shadow: 0 2px 8px rgba(248, 87, 166, 0.5); /* Subtle glow shadow */
    transition: background 0.3s ease, transform 0.2s ease; /* Smooth hover effects */
    padding: 10px 20px;
    border-radius: 4px; /* Rounded corners like Myntra buttons */
    cursor: pointer;
}

.btn-info:hover {
    background: linear-gradient(90deg, #ff5858 0%, #f857a6 100%); /* Reverse gradient on hover for dynamism */
    transform: translateY(-2px); /* Slight lift effect */
    box-shadow: 0 4px 12px rgba(248, 87, 166, 0.7);
}

</style>