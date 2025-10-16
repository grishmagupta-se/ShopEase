
<div class="container mt-4">
    <h1>Processing Orders</h1>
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
        <p>No processing orders found.</p>
    <?php endif; ?>
    <a href="/admin" class="btn btn-info">Back to Dashboard</a>
</div>

<style>
/* Myntra-Inspired UI Theme for Processing Orders Page */
/* Inspired by Myntra's vibrant, clean, and modern e-commerce style: light backgrounds, bold accents in pink/red/orange, sans-serif fonts, subtle shadows, and user-friendly elements. */

body, .container {
    background: #ffffff; /* Clean white background like Myntra's pages */
    color: #29303e; /* Dark gray for text, matching Myntra's gunmetal */
    font-family: 'Montserrat', sans-serif; /* Modern sans-serif font similar to Myntra's UI */
}

h1 {
    color: #e72744; /* Imperial Red accent for headings, vibrant like Myntra's logo */
    text-shadow: none; /* Remove neon glow for a clean look */
    font-size: 24px; /* Balanced size for readability */
    margin-bottom: 20px;
}

table {
    background: #ffffff; /* Light background */
    border-radius: 8px; /* Subtle rounding */
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); /* Soft shadow for depth, Myntra-style elevation */
    border: 1px solid #e0e0e0; /* Light border */
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    color: #29303e; /* Dark text */
    padding: 12px; /* Spacious padding for comfort */
    text-align: left;
    border-bottom: 1px solid #e0e0e0; /* Subtle row separators */
}

table th {
    background: #f8f8f8; /* Light gray header background */
    font-weight: 600; /* Bold headers */
}

table tr:nth-child(even) {
    background: #f9f9f9; /* Very subtle alternating rows for readability */
}

table tr:hover {
    background: #f1f1f1; /* Hover effect for interactivity, like Myntra's product lists */
}

.btn-info {
    border: none;
    font-weight: 600;
    color: #ffffff; /* White text on buttons */
    background: linear-gradient(90deg, #fd913c 0%, #f05524 100%); /* Orange gradient inspired by Myntra's warm accents */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    transition: background 0.3s ease, transform 0.2s; /* Smooth transitions */
    padding: 10px 20px;
    border-radius: 4px; /* Rounded corners */
    cursor: pointer;
}

.btn-info:hover {
    background: linear-gradient(90deg, #f05524 0%, #fd913c 100%); /* Reverse gradient on hover for dynamic feel */
    transform: translateY(-2px); /* Slight lift effect, modern like Myntra's buttons */
}

</style>