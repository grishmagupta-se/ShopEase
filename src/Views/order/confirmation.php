<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Order Confirmation</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h3 class="mb-3">Thank You for Your Order!</h3>
                    <p class="lead">Your order #<?= $order['id']; ?> has been placed successfully.</p>
                    
                    <div class="alert alert-info mt-4">
                        <p class="mb-0">We'll send you an email confirmation with order details to <strong><?= htmlspecialchars($order['shipping_email']); ?></strong></p>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Order Summary</h5>
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th>Order Number:</th>
                                    <td>#<?= $order['id']; ?></td>
                                </tr>
                                <tr>
                                    <th>Order Date:</th>
                                    <td><?= date('F j, Y, g:i a', strtotime($order['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Order Total:</th>
                                    <td>$<?= number_format($order['total_amount'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Payment Method:</th>
                                    <td>Cash on Delivery</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        <a href="/account/orders" class="btn btn-primary">View My Orders</a>
                        <a href="/" class="btn btn-outline-secondary ml-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>

    :root {
    --myntra-background: #ffffff; /* Light white background */
    --myntra-surface: #fff5f8; /* Soft pink surface */
    --myntra-border: 1.5px solid #ff3f6c; /* Myntra pink border */
    --myntra-primary: #ff3f6c; /* Myntra signature pink */
    --myntra-success: #20bd99; /* Green for success */
    --myntra-warning: #f7931e;
    --myntra-danger: #f44336;
    --myntra-text: #282c3f; /* Dark text for contrast */
    --myntra-text-muted: #696b79; /* Muted gray text */
    --myntra-radius: 14px;
}

body {
    background-color: var(--myntra-background);
    color: var(--myntra-text);
    font-family: 'Montserrat', sans-serif;
}

.container {
    max-width: 960px;
    margin: 50px auto;
    padding: 0 20px;
}

.card {
    background-color: var(--myntra-surface);
    border-radius: var(--myntra-radius);
    border: var(--myntra-border);
    box-shadow: 0 0 20px rgba(255, 63, 108, 0.1);
    color: var(--myntra-text);
    padding: 36px;
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 0 30px rgba(255, 63, 108, 0.3), 0 5px 15px rgba(255, 63, 108, 0.2);
}

.card-header {
    background-color: var(--myntra-primary);
    color: #ffffff;
    padding: 24px;
    border-top-left-radius: var(--myntra-radius);
    border-top-right-radius: var(--myntra-radius);
    font-weight: 700;
    font-size: 1.75rem;
    text-align: center;
}

.card-body {
    text-align: center;
}

.card-body i {
    color: var(--myntra-success);
    font-size: 4.5rem;
    margin-bottom: 1.2rem;
    text-shadow: 0 0 14px rgba(32, 189, 153, 0.5);
}

h3 {
    color: var(--myntra-primary);
    font-weight: 700;
    letter-spacing: 0.04em;
}

.lead {
    font-size: 1.35rem;
    margin-bottom: 1.2rem;
}

.alert-info {
    background-color: #fff0f5;
    border: 1.5px solid var(--myntra-primary);
    color: var(--myntra-primary);
    padding: 18px;
    margin-top: 36px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(255, 63, 108, 0.1) inset;
}

.alert-info strong {
    color: var(--myntra-success);
}

.order-summary {
    background-color: #ffe6f0; /* light pink background */
    color: #5a2a4a; /* dark pink text for contrast */
    padding: 30px 40px;
    border-radius: 20px;
    border: 1.8px solid #ff4da6;
    box-shadow: 0 4px 15px rgba(255, 77, 166, 0.3);
    max-width: 700px;
    margin: 30px auto;
    font-family: 'Montserrat', sans-serif;
}

.order-summary h2,
.order-summary h3 {
    color: #d6006c; /* strong pink headline color */
    font-weight: 700;
    margin-bottom: 20px;
}

.order-summary p,
.order-summary span {
    color: #6a2a4a; /* medium pink for body text */
    font-size: 1rem;
    margin-bottom: 12px;
    display: block;
}

.order-summary table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
    margin-top: 20px;
    font-size: 1rem;
    border-radius: 14px;
    overflow: hidden;
}

.order-summary table th,
.order-summary table td {
    background-color: #ffd6e8;
    padding: 18px 22px; /* more space for clarity */
    border-radius: 12px;
    color: #5a2a4a;
    text-align: left;
    vertical-align: middle;
    box-shadow: inset 0 -1px 0 #ff4da633;
}

.order-summary table th {
    font-weight: 700;
    font-size: 1.1rem;
    border-bottom: none;
    box-shadow: none;
}

.order-summary table td:last-child {
    text-align: right;
}

.order-summary button {
    background: linear-gradient(90deg, #ff4da6, #d6006c);
    color: #fff !important;
    font-weight: 700;
    padding: 14px 36px;
    border-radius: 28px;
    border: none;
    box-shadow: 0 0 20px #ff4da6cc, 0 0 30px #d6006ccf;
    transition: background 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    margin-top: 30px;
    display: inline-block;
}

.order-summary button:hover {
    background: linear-gradient(90deg, #d6006c, #ff4da6);
    box-shadow: 0 0 28px #d6006ccc, 0 0 40px #ff4da6cc;
}
.card table {
    background: transparent !important;
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 12px !important;
    color: var(--myntra-text, #282c3f);
    font-family: 'Montserrat', sans-serif;
}

.card table tbody tr {
    background-color: var(--myntra-surface, #fff5f8) !important;
    border-radius: 14px;
    box-shadow: 0 0 8px rgba(14, 177, 169, 0.15);
}

.card table th, .card table td {
    padding: 16px 22px !important;
    color: var(--myntra-text, #282c3f) !important;
    font-weight: 600;
    vertical-align: middle;
    border: none !important;
}

.card table th {
    color: var(--myntra-primary, #0eb1a9) !important;
    text-align: left;
}

.card table td {
    text-align: right;
}


.btn {
    display: inline-block;
    padding: 14px 32px;
    border-radius: 30px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: background-color 0.4s ease, color 0.4s ease;
    margin: 0 12px;
    text-decoration: none;
    font-size: 1.1rem;
}

.btn-primary {
    background: var(--myntra-primary);
    color: #ffffff;
    box-shadow: 0 0 18px rgba(255, 63, 108, 0.4);
}

.btn-primary:hover {
    background: #ff527b;
    color: #ffffff;
}

.btn-outline-secondary {
    background: transparent;
    border: 2px solid var(--myntra-primary);
    color: var(--myntra-primary);
}

.btn-outline-secondary:hover {
    background: var(--myntra-primary);
    color: #ffffff;
}

.mt-4 {
    margin-top: 1.75rem;
}

.mb-4 {
    margin-bottom: 1.75rem;
}

.mb-3 {
    margin-bottom: 1.2rem;
}

.btn-view-orders {
    background: linear-gradient(90deg, #ff3f6c, #ff527b); /* Myntra-inspired pink gradient */
    color: #fff !important;
    font-weight: 700;
    padding: 14px 36px;
    border-radius: 28px;
    border: none;
    box-shadow: 0 0 18px rgba(255, 63, 108, 0.4), 0 0 28px rgba(255, 82, 123, 0.4);
    transition: background 0.4s ease, box-shadow 0.4s ease;
}

.btn-view-orders:hover {
    background: linear-gradient(90deg, #ff527b, #ff3f6c);
    box-shadow: 0 0 24px rgba(255, 63, 108, 0.6), 0 0 40px rgba(255, 82, 123, 0.6);
    color: #fff !important;
}
.card-header.bg-success {
    background-color: #282c3f !important; /* Bootstrap's blue */
    color: #fff !important;
}

.card-body .fa-check-circle {
    color: #282c3f !important; /* blue tick mark */
}

.alert.alert-info {
    background-color: #cce5ff !important;
    border-color: #b8daff !important;
    color: #282c3f!important;
    font-weight: 600;
}

.alert.alert-info strong {
    color: #282c3f!important; /* dark blue email text */
}



    </style>