<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Checkout - ShopEase</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet" />

</head>
<body>


<div class="container">
<h1>Checkout</h1>
<form action="/order/place" method="post">
    <div class="checkout-container">
        <div class="checkout-form">
            <div class="form-section">
                <h2>Shipping Information</h2>
                <div class="form-group">
                    <label for="shipping_name">Full Name</label>
                    <input type="text" id="shipping_name" name="shipping_name" placeholder="Enter full name" required>
                </div>
                <div class="form-group">
                    <label for="shipping_address_line1">Address Line 1</label>
                    <input type="text" id="shipping_address_line1" name="shipping_address_line1" placeholder="Street address, P.O. box" required>
                </div>
                <div class="form-group">
                    <label for="shipping_address_line2">Address Line 2</label>
                    <input type="text" id="shipping_address_line2" name="shipping_address_line2" placeholder="Apartment, suite, unit, building, floor, etc. (optional)">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="shipping_city">City</label>
                        <input type="text" id="shipping_city" name="shipping_city" placeholder="City" required>
                    </div>
                    <div class="form-group">
                        <label for="shipping_state">State/Province</label>
                        <input type="text" id="shipping_state" name="shipping_state" placeholder="State or Province" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="shipping_country">Country</label>
                        <input type="text" id="shipping_country" name="shipping_country" placeholder="Country" required>
                    </div>
                    <div class="form-group">
                        <label for="shipping_postcode">Postal/Zip Code</label>
                        <input type="text" id="shipping_postcode" name="shipping_postcode" placeholder="Postal or Zip code" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="shipping_phone">Phone Number</label>
                    <input type="text" id="shipping_phone" name="shipping_phone" placeholder="Phone number" required>
                </div>
                <div class="form-group">
                    <label for="shipping_email">Email Address</label>
                    <input type="email" id="shipping_email" name="shipping_email" placeholder="Email" required>
                </div>
            </div>

            <div class="form-section payment-options">
                <h2>Payment Method</h2>
                <div class="payment-option">
                    <input type="radio" id="payment_cod" name="payment_method" value="cod" checked required />
                    <label for="payment_cod">
                        Cash on Delivery
                        <div class="payment-description">Pay when you receive your order.</div>
                    </label>
                </div>
                <div class="payment-option">
                    <input type="radio" id="payment_card" name="payment_method" value="card" />
                    <label for="payment_card">
                        Credit / Debit Card
                        <div class="payment-description">We accept Visa, MasterCard, and more.</div>
                    </label>
                </div>
                <div class="payment-option">
                    <input type="radio" id="payment_paypal" name="payment_method" value="paypal" />
                    <label for="payment_paypal">
                        PayPal
                        <div class="payment-description">Secure payment through PayPal.</div>
                    </label>
                </div>
            </div>

            <div class="form-section">
                <h2>Order Notes</h2>
                <div class="form-group">
                    <textarea id="order_notes" name="order_notes" rows="4" placeholder="Any special instructions or requests?"></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Place Order</button>
                <button type="reset" class="btn btn-secondary">Cancel</button>
            </div>
        </div>

        <div class="order-summary">
            <h2>Order Summary</h2>
            <!-- Replace with your dynamic cart items summary -->
            <div class="cart-item">
                <div class="item-details">
                    <h3>Product 1</h3>
                    <div class="item-price">
                        <span class="original-price">$50.00</span>
                        <span class="sale-price">$39.99</span>
                    </div>
                    <div class="item-quantity">Quantity: 1</div>
                </div>
            </div>
            <!-- Repeat for each cart item -->

            <div class="order-totals">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>$39.99</span>
                </div>
                <div class="total-row">
                    <span>Shipping:</span>
                    <span>$5.00</span>
                </div>
                <div class="total-row">
                    <span>Tax:</span>
                    <span>$3.20</span>
                </div>
                <div class="grand-total">Total: $48.19</div>
            </div>
        </div>
    </div>
</form>



<script>
    // Add global error handler
    window.onerror = function(message, source, lineno, colno, error) {
        console.error('JavaScript error:', message, 'at', source, 'line', lineno);
        return false;
    };

    // Toggle new address form when "Use a new address" is selected
    const addressRadios = document.querySelectorAll('input[name="address_id"]');
    const newAddressForm = document.getElementById('new-address-form');

    if (addressRadios && newAddressForm) {
        addressRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'new') {
                    newAddressForm.style.display = 'block';
                } else {
                    newAddressForm.style.display = 'none';
                }
            });
        });
    }

    // Enhanced form submission debugging
    document.querySelector('form[action="/order/place"]').addEventListener('submit', function(e) {
        console.log('Form is being submitted');

        // Log all form data
        const formData = new FormData(this);
        const formDataObj = {};
        formData.forEach((value, key) => {
            formDataObj[key] = value;
        });
        console.log('Form data:', formDataObj);

        // Check if any required fields are empty
        const requiredFields = [
            'shipping_name', 'shipping_address_line1', 'shipping_city',
            'shipping_state', 'shipping_country', 'shipping_postcode',
            'shipping_phone', 'shipping_email'
        ];

        let missingFields = [];
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (input && !input.value.trim()) {
                missingFields.push(field);
            }
        });

        if (missingFields.length > 0) {
            console.error('Missing required fields:', missingFields);
            alert('Please fill in all required fields: ' + missingFields.join(', ').replace(/_/g, ' '));
            e.preventDefault();
            return false;
        }

        // Check if phone number is valid
        const phoneInput = document.getElementById('shipping_phone');
        const phoneRegex = /^\d{10}$/; // Example regex for a 10-digit phone number

        if (!phoneInput.value.trim()) {
            console.error('Phone number is required');
            alert('Please enter a phone number');
            e.preventDefault();
            return false;
        }

        if (!phoneRegex.test(phoneInput.value)) {
            console.error('Invalid phone number format');
            alert('Please enter a valid 10-digit phone number');
            e.preventDefault();
            return false;
        }

        // Continue with form submission
        return true;
    });

    // Add this to ensure the form submits properly
    document.getElementById('place-order-btn').addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Place order button clicked');

        // Get the form
        const form = document.getElementById('checkout-form');

        // Check if using a new address
        if (document.getElementById('address_new') && document.getElementById('address_new').checked) {
            // Validate required fields for new address
            const requiredFields = [
                'shipping_name', 'shipping_address_line1', 'shipping_city',
                'shipping_state', 'shipping_country', 'shipping_postcode',
                'shipping_phone', 'shipping_email'
            ];

            let missingFields = [];
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (input && !input.value.trim()) {
                    missingFields.push(field);
                }
            });

            if (missingFields.length > 0) {
                console.error('Missing required fields:', missingFields);
                alert('Please fill in all required fields: ' + missingFields.join(', ').replace(/_/g, ' '));
                return false;
            }
        }

        // Submit the form
        console.log('Submitting form...');
        form.submit();
    });
</script>
 

    <style>
        :root {
    --primary-pink: #ff3f6c;
    --primary-pink-dark: #e0345a;
    --text-dark: #282c3f;
    --text-grey: #535766;
    --background-light: #f3e9e9ff;
    --background-grey: #fafafaff;
    --border-light: #48484eff;
}

body {
    font-family: 'Montserrat', sans-serif;
    background: var(--background-light);
    color: var(--text-dark);
    margin: 0;
    padding: 0;
}

h1, h2, h3, h6 {
    color: var(--primary-pink);
    margin-top: 0;
}

.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 20px;
}

.checkout-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 20px;
}

.checkout-form {
    flex: 2;
    min-width: 300px;
    background: var(--background-light);
    padding: 25px;
    border-radius: 12px;
    border: 1.5px solid var(--border-light);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.order-summary {
    flex: 1;
    min-width: 300px;
    background: var(--background-grey);
    padding: 20px;
    border-radius: 12px;
    border: 1.5px solid var(--border-light);
    align-self: flex-start;
    position: sticky;
    top: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border-light);
}

.form-section h2 {
    margin-bottom: 15px;
    font-size: 1.5rem;
    color: var(--primary-pink);
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--text-grey);
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1.5px solid var(--border-light);
    border-radius: 8px;
    background: var(--background-light);
    color: var(--text-dark);
    font-size: 0.95rem;
    transition: border-color .2s, box-shadow .2s;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-pink);
    box-shadow: 0 0 10px rgba(255, 63, 108, 0.3);
}

.form-row {
    display: flex;
    gap: 15px;
}

.form-row .form-group {
    flex: 1;
}

.payment-options {
    margin-top: 20px;
}

.payment-option {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border: 1.5px solid var(--border-light);
    border-radius: 8px;
    background: var(--background-light);
    cursor: pointer;
    transition: border-color 0.3s ease, background-color 0.3s ease;
    margin-bottom: 10px;
}

.payment-option:hover,
.payment-option input[type="radio"]:checked + label {
    border-color: var(--primary-pink);
    background: rgba(255, 63, 108, 0.05);
}

.payment-option label {
    font-weight: bold;
    color: var(--primary-pink);
    cursor: pointer;
}

.payment-description {
    font-size: 0.85rem;
    color: var(--text-grey);
}

.payment-option input[type="radio"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary-pink);
    cursor: pointer;
}

.btn {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
    cursor: pointer;
    background: none;
    border: none;
}

.btn-primary {
    background: var(--primary-pink);
    color: #fff;
    font-weight: 700;
    border: none;
    box-shadow: 0 0 22px rgba(255, 63, 108, 0.4);
}

.btn-primary:hover {
    background: var(--primary-pink-dark);
    color: #fff;
}

.btn-secondary {
    background: transparent;
    border: 2px solid var(--primary-pink);
    color: var(--primary-pink);
}

.btn-secondary:hover {
    background: var(--primary-pink);
    color: #fff;
}

.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 15px;
}

.cart-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-light);
}

.item-details h3 {
    margin: 0 0 5px 0;
    font-size: 1rem;
    color: var(--primary-pink);
}

.item-price {
    margin: 0 0 5px 0;
    font-size: 0.95rem;
}

.original-price {
    text-decoration: line-through;
    color: #999;
    margin-right: 5px;
}

.sale-price {
    color: #e53935;
    font-weight: bold;
}

.item-quantity {
    color: var(--text-grey);
    font-size: 0.9rem;
}

.order-totals {
    margin-top: 20px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--border-light);
    font-size: 0.95rem;
}

.grand-total {
    font-weight: bold;
    font-size: 1.2rem;
    border-top: 2px solid rgba(255, 63, 108, 0.2);
    margin-top: 15px;
    padding-top: 12px;
    color: var(--primary-pink);
}

@media (max-width: 768px) {
    .checkout-container {
        flex-direction: column;
    }
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    .order-summary {
        position: static;
    }
}

    </style>
    </body>
</html>
