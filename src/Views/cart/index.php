<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Shopping Cart - ShoppingApp' ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>


<div class="container">
    <h1>Shopping Cart</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="alert alert-info">
            Please <a href="/login">login</a> to view your cart.
        </div>
    <?php elseif (empty($cartItems)): ?>
        <div class="empty-cart">
            <p>Your cart is empty.</p>
            <a href="/products" class="btn">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td class="product-info" data-label="Product">
                                    <?php if (!empty($item['image_url'])): ?>
                                        <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="product-thumbnail">
                                    <?php endif; ?>
                                    <div>
                                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                                        <a href="/product/<?= $item['product_id'] ?>">View Details</a>
                                    </div>
                                </td>
                                <td class="price" data-label="Price">$<?= number_format($item['price'], 2) ?></td>
                                <td class="quantity" data-label="Quantity">
                                    <form action="/cart/update-quantity" method="post" class="quantity-form">
                                        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="99" class="quantity-input">
                                        <button type="submit" class="update-btn">Update</button>
                                    </form>
                                </td>
                                <td class="subtotal" data-label="Subtotal">$<?= number_format($item['subtotal'], 2) ?></td>
                                <td class="actions" data-label="Actions">
                                    <a href="/cart/remove/<?= $item['id'] ?>" class="remove-btn" onclick="return confirm('Are you sure you want to remove this item?')">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
               
            </div>
            
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?= number_format($cartTotal, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>Calculated at checkout</span>
                </div>
                <div class="summary-row total">
                    <span>Estimated Total:</span>
                    <span>$<?= number_format($cartTotal, 2) ?></span>
                </div>
                <div class="cart-actions">
           
                    <a href="/products" class="btn continue-shopping">Continue Shopping</a>
                    <a href="/cart/clear" class="btn clear-cart" onclick="return confirm('Are you sure you want to clear your cart?')">Clear Cart</a>
                     <?php if (!empty($cartItems)): ?>
                    <div class="d-flex justify-content-end mt-4">
                        <a href="/checkout" class="btn btn-primary">Proceed to Checkout</a>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>



<style>
.cart-container h1 {
    text-align: center; /* Centers the text in the heading */
}

.btn {
    background-color: #ffffff;
    color: #ff3f6c; /* Pink text on white for secondary buttons */
    padding: 12px;
    border: 1px solid #ff3f6c;
    border-radius: 4px;
    font-weight: 500;
    text-transform: uppercase;
    transition: background-color 0.3s ease; /* Smooth transition for hover */
    display: inline-block; /* Added to make the button inline-block for centering */
    margin: 0 auto; /* Centers the button horizontally */
}

.btn:hover {
    background-color: #ff69b4; /* Hot pink hover background (adjusted for a vibrant 'photo pink' effect) */
    color: #ffffff; /* White text on hover for better contrast */
}
  .cart-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 20px;
    justify-content: center; /* Centers the cart content horizontally for a balanced layout */
}

.cart-items {
    flex: 2;
    min-width: 300px;
    order: 1; /* Positions items first in the flex order */
}

.cart-summary {
    flex: 1;
    min-width: 250px;
    background-color: #ffffff; /* Changed to white for light theme, matching Myntra's clean look */
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid #eaeaec; /* Subtle border similar to Myntra's summary sections */
    order: 3; /* Positions summary last in the flex order */
}

/* If you have a middle section for the cart (e.g., .cart-middle), add this to place it between items and summary */
.cart-middle {
    order: 2; /* Places this in between items and summary */
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 1; /* Adjust flex as needed to fit between */
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th, .cart-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eaeaec; /* Lighter border matching Myntra's style */
}

.cart-table th {
    background-color: #f5f5f5;
    font-weight: 500; /* Medium weight for headers, as in Myntra */
    color: #3e4152; /* Myntra's text color for headers */
}

.product-info {
    display: flex;
    align-items: center;
}

.product-thumbnail {
    width: 80px; /* Slightly larger thumbnails like Myntra's bag items */
    height: 100px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 4px;
}

.quantity-form {
    display: flex;
    align-items: center;
}

.quantity-input {
    width: 60px;
    padding: 5px;
    margin-right: 5px;
    border: 1px solid #d4d5d9; /* Myntra-style input borders */
    border-radius: 4px;
}

.update-btn {
    padding: 5px 10px;
    background-color: #535766; /* Myntra's gray for secondary actions */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.remove-btn {
    color: #ff3f6c; /* Myntra's primary pink for remove actions */
    text-decoration: none;
}

.remove-btn:hover {
    text-decoration: underline;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eaeaec; /* Consistent light borders */
    color: #3e4152; /* Myntra text color */
}

.total {
    font-weight: bold;
    font-size: 1.1em;
    margin-top: 10px;
    color: #282c3f; /* Darker text for totals, matching Myntra */
}

.cart-actions {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.checkout-btn {
    background-color: #ff3f6c; /* Myntra's primary pink for checkout */
    color: white;
    padding: 12px;
    border: none;
    border-radius: 4px;
    font-weight: 500;
    text-transform: uppercase; /* Uppercase like Myntra buttons */
}

.continue-shopping {
    background-color: #ffffff;
    color: #ff3f6c; /* Pink text on white for secondary buttons */
    padding: 12px;
    border: 1px solid #ff3f6c;
    border-radius: 4px;
    font-weight: 500;
    text-transform: uppercase;
    transition: background-color 0.3s ease; /* Smooth transition for hover */
}

.continue-shopping:hover {
    background-color: #ff69b4; /* Hot pink hover background (adjusted for a vibrant 'photo pink' effect) */
    color: #ffffff; /* White text on hover for better contrast */
}

.clear-cart {
    background-color: #ffffff;
    color: #535766; /* Gray for clear action */
    padding: 12px;
    border: 1px solid #535766;
    border-radius: 4px;
    font-weight: 500;
}

.empty-cart {
    text-align: center;
    padding: 40px;
    background-color: #ffffff; /* White background */
    border-radius: 8px;
    margin-top: 20px;
    border: 1px solid #eaeaec;
}

.empty-cart p {
    font-size: 1.2em;
    margin-bottom: 20px;
    color: #282c3f; /* Myntra text color */
}

@media (max-width: 768px) {
    .cart-container {
        flex-direction: column;
    }
    
    .cart-items {
        width: 100%;
        margin-bottom: 20px;
    }
    
    .cart-summary {
        width: 100%;
    }
    
    .cart-table {
        display: block;
    }
    
    .cart-table thead {
        display: none; /* Hide table headers on mobile */
    }
    
    .cart-table tbody {
        display: block;
    }
    
    .cart-table tr {
        display: block;
        margin-bottom: 20px;
        border: 1px solid #eaeaec;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .cart-table td {
        display: block;
        text-align: right;
        padding: 8px 0;
        border: none;
        position: relative;
    }
    
    .cart-table td:before {
        content: attr(data-label);
        float: left;
        font-weight: 500;
        color: #3e4152;
    }
    
    .cart-table td.product-info {
        display: flex;
        text-align: left;
        padding-left: 0;
    }
    
    .product-thumbnail {
        max-width: 80px;
        margin-right: 10px;
    }
    
    .quantity-form {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }
    
    .quantity-input {
        width: 60px;
        margin-right: 10px;
    }
    
    .cart-actions {
        display: flex;
        flex-direction: column;
    }
    
    .cart-actions .btn {
        margin-bottom: 10px;
        width: 100%;
        text-align: center;
    }
}


</style>

</body>
</html>