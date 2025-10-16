<?php
namespace App\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use App\Models\Address;
use App\Services\MailService;
use App\Services\ViewService;

class OrderController
{
    protected $order;
    protected $product;
    protected $cart;
    protected $user;
    protected $address;
    protected $mailService;
    protected $viewService;
    protected $db; // Add this property
    
    public function __construct()
    {
        $this->db = new \PDO('mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
        $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        
        $this->order = new Order($this->db);
        $this->product = new Product($this->db);
        $this->cart = new Cart($this->db);
        $this->user = new User($this->db);
        $this->address = new Address($this->db);
        $this->mailService = new MailService();
        $this->viewService = new ViewService();
    }


    
    
/**
 * Cancel an order
 */
public function cancelOrder()
{
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = 'Please log in to cancel your order';
        header('Location: /login');
        exit;
    }
    
    $userId = $_SESSION['user_id'];
    $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
    
    if (empty($orderId)) {
        $_SESSION['error'] = 'Invalid order ID';
        header('Location: /account/orders');
        exit;
    }
    
    // Get the order
    $order = $this->order->getById($orderId);
    
    // Check if order exists and belongs to the current user
    if (!$order || $order['user_id'] != $userId) {
        $_SESSION['error'] = 'Order not found';
        header('Location: /account/orders');
        exit;
    }
    
    // Check if order can be cancelled (only pending orders can be cancelled)
    if ($order['status'] !== 'pending') {
        $_SESSION['error'] = 'Only pending orders can be cancelled';
        header('Location: /account/orders/' . $orderId);
        exit;
    }
    
    // Update order status to cancelled
    $updateData = [
        'status' => 'cancelled'
    ];
    
    $success = $this->order->updateStatus($orderId, $updateData);
    
    if ($success) {
        // Send cancellation email notification
        $this->sendOrderCancellationEmail($orderId);
        
        $_SESSION['success'] = 'Order has been cancelled successfully';
    } else {
        $_SESSION['error'] = 'Failed to cancel order. Please try again.';
    }
    
    header('Location: /account/orders/' . $orderId);
    exit;
}

/**
 * Send order cancellation email
 * 
 * @param int $orderId
 */
private function sendOrderCancellationEmail($orderId)
{
    $order = $this->order->getById($orderId);
    
    if (!$order) {
        return false;
    }
    
    $subject = 'Order Cancellation - Order #' . $orderId;
    
    // Build email body
    $body = '<h2>Order Cancellation Confirmation</h2>';
    $body .= '<p>Your order #' . $orderId . ' has been cancelled as requested.</p>';
    
    $body .= '<p>If you did not request this cancellation or have any questions, please contact our customer support.</p>';
    
    $body .= '<p>Thank you for shopping with us!</p>';
    
    // Send email
    return $this->mailService->send($order['shipping_email'], $subject, $body);
}
    /**
     * Show checkout page
     */
    public function checkout()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = '/checkout';
            $_SESSION['error'] = 'Please log in to continue with checkout';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get cart items
        $cartItems = $this->cart->getCartItems($userId);
        
        // Check if cart is empty
        if (empty($cartItems)) {
            $_SESSION['error'] = 'Your cart is empty';
            header('Location: /cart');
            exit;
        }
        
        // Calculate cart total
        $cartTotal = $this->cart->getCartTotal($userId);
        
        // Get user information
        $user = $this->user->findById($userId);
        
        // Get user addresses
        $addresses = $this->address->getAddressesByUserId($userId);
        
        // Render checkout view
        require_once __DIR__ . '/../Views/checkout.php';
    }
    
    /**
     * Process order submission
     */
    public function placeOrder()
    {
        // Enhanced debugging
        error_log("placeOrder method called");
        error_log("POST data: " . print_r($_POST, true));
        error_log("SESSION data: " . print_r($_SESSION, true));
        
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            error_log("User not logged in");
            $_SESSION['error'] = 'Please log in to place an order';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get cart items
        $cartItems = $this->cart->getCartItems($userId);
        
        // Check if cart is empty
        if (empty($cartItems)) {
            $_SESSION['error'] = 'Your cart is empty';
            header('Location: /cart');
            exit;
        }
        
        // Calculate cart total
        $cartTotal = $this->cart->getCartTotal($userId);
        
        // Get shipping information
        $shippingAddressId = null;
        $shippingName = '';
        $shippingAddressLine1 = '';
        $shippingAddressLine2 = '';
        $shippingCity = '';
        $shippingState = '';
        $shippingCountry = '';
        $shippingPostcode = '';
        $shippingPhone = '';
        $shippingEmail = '';
        
        // Check if using existing address
        if (!empty($_POST['address_id']) && $_POST['address_id'] !== 'new') {
            $addressId = (int)$_POST['address_id'];
            $address = $this->address->getAddressById($addressId);
            
            if (!$address || $address['user_id'] != $userId) {
                $_SESSION['error'] = 'Invalid address selected';
                header('Location: /checkout');
                exit;
            }
            
            $user = $this->user->findById($userId);
            $shippingAddressId = $addressId;
            $shippingName = $user['firstname'] . ' ' . $user['lastname']; // Fixed column names
            $shippingAddressLine1 = $address['address_line1'];
            $shippingAddressLine2 = $address['address_line2'];
            $shippingCity = $address['city'];
            $shippingState = $address['state'];
            $shippingCountry = $address['country'];
            $shippingPostcode = $address['postcode'];
            $shippingPhone = $address['phone'];
            $shippingEmail = $user['email']; // Fixed column names
        } else {
            // Validate form data
            $requiredFields = ['shipping_name', 'shipping_address_line1', 'shipping_city', 'shipping_state', 
                              'shipping_country', 'shipping_postcode', 'shipping_phone', 'shipping_email'];
            
            foreach ($requiredFields as $field) {
                if (empty($_POST[$field])) {
                    $_SESSION['error'] = 'Please fill in all required fields';
                    header('Location: /checkout');
                    exit;
                }
            }
            
            $shippingName = $_POST['shipping_name'];
            $shippingAddressLine1 = $_POST['shipping_address_line1'];
            $shippingAddressLine2 = $_POST['shipping_address_line2'] ?? '';
            $shippingCity = $_POST['shipping_city'];
            $shippingState = $_POST['shipping_state'];
            $shippingCountry = $_POST['shipping_country'];
            $shippingPostcode = $_POST['shipping_postcode'];
            $shippingPhone = $_POST['shipping_phone'];
            $shippingEmail = $_POST['shipping_email'];
            
            // Save as new address if requested
            if (isset($_POST['save_address']) && $_POST['save_address'] == 1) {
                $addressData = [
                    'user_id' => $userId,
                    'address_line1' => $shippingAddressLine1,
                    'address_line2' => $shippingAddressLine2,
                    'city' => $shippingCity,
                    'state' => $shippingState,
                    'country' => $shippingCountry,
                    'postcode' => $shippingPostcode,
                    'phone' => $shippingPhone,
                    'is_default' => isset($_POST['is_default']) ? 1 : 0
                ];
                
                // If this is set as default, unset any existing default
                if (isset($_POST['is_default']) && $_POST['is_default'] == 1) {
                    $this->address->unsetDefaultForUser($userId);
                }
                
                $newAddressId = $this->address->create($addressData);
                if ($newAddressId) {
                    $shippingAddressId = $newAddressId;
                }
            }
        }
        
        // Prepare order data
        $orderData = [
            'user_id' => $userId,
            'total_amount' => $cartTotal,
            'shipping_name' => $shippingName,
            'shipping_address_id' => $shippingAddressId,
            'shipping_address_line1' => $shippingAddressLine1,
            'shipping_address_line2' => $shippingAddressLine2,
            'shipping_city' => $shippingCity,
            'shipping_state' => $shippingState,
            'shipping_country' => $shippingCountry,
            'shipping_postcode' => $shippingPostcode,
            'shipping_phone' => $shippingPhone,
            'shipping_email' => $shippingEmail,
            'shipping_cost' => isset($_POST['shipping_cost']) ? (float)$_POST['shipping_cost'] : 0,
            'tax_amount' => isset($_POST['tax_amount']) ? (float)$_POST['tax_amount'] : 0,
            'payment_method' => $_POST['payment_method'] ?? 'cod',
            'notes' => $_POST['order_notes'] ?? '',
            'status' => 'pending' // Default status is pending
        ];
        
        // Create order
        $orderId = $this->order->create($orderData);
        
        if (!$orderId) {
            $_SESSION['error'] = 'Failed to create order. Please try again.';
            header('Location: /checkout');
            exit;
        }
        
        // Prepare order items
        $orderItems = [];
        foreach ($cartItems as $item) {
            // Add debugging
            error_log('Processing cart item: ' . print_r($item, true));
            
            $orderItems[] = [
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['sale_price'] > 0 ? $item['sale_price'] : $item['price'],
                'quantity' => $item['quantity']
            ];
        }
        
        // Add debugging
        error_log('Order items prepared: ' . print_r($orderItems, true));
        
        // Add order items
        $success = $this->order->addOrderItems($orderId, $orderItems);
        
        if (!$success) {
            error_log('Failed to add order items: ' . print_r($orderItems, true));
            $_SESSION['error'] = 'Failed to process order items. Please contact support.';
            header('Location: /checkout');
            exit;
        }
        
        // Send order confirmation email
        $this->sendOrderConfirmation($orderId);
        
        // Clear cart
        $this->cart->clearCart($userId);
        
        // Set success message
        $_SESSION['success'] = 'Your order has been placed successfully! Order #' . $orderId;
        
        // Redirect to order confirmation page
        header('Location: /order/confirmation/' . $orderId);
        exit;
    }
    public function adminAllOrders() {
    return $this->adminOrders();
}

    /**
     * Show order confirmation page
     * 
     * @param int $orderId
     */
    public function confirmation($orderId)
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order details
        $order = $this->order->getById($orderId);
        
        // Check if order exists and belongs to the current user
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: /account/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->order->getOrderItems($orderId);
        
        $data = [
            'title' => 'Order Confirmation - ShoppingApp',
            'order' => $order,
            'orderItems' => $orderItems
        ];
        
        $this->viewService->render('order/confirmation', $data);
    }
    
    /**
     * Show user's order history
     */
    public function orderHistory()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get user's orders
        $orders = $this->order->getByUserId($userId);
        
        $data = [
            'title' => 'Order History - ShoppingApp',
            'orders' => $orders
        ];
        
        $this->viewService->render('account/orders', $data);
    }
    
    /**
     * Show order details
     * 
     * @param int $orderId
     */
    public function orderDetails($orderId)
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order details
        $order = $this->order->getById($orderId);
        
        // Check if order exists and belongs to the current user
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: /account/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->order->getOrderItems($orderId);
        
        $data = [
            'title' => 'Order Details - ShoppingApp',
            'order' => $order,
            'orderItems' => $orderItems
        ];
        
        $this->viewService->render('account/order_details', $data);
    }
    /**
     * Admin: Show all orders
     */
    public function adminOrders()
    {
        // Determine status from URL
        $uri = $_SERVER['REQUEST_URI'];
        $status = null;
        
        if (strpos($uri, '/admin/orders/pending') !== false) {
            $status = 'pending';
        } elseif (strpos($uri, '/admin/orders/processing') !== false) {
            $status = 'processing';
        } elseif (strpos($uri, '/admin/orders/shipped') !== false) {
            $status = 'shipped';
        }
        
        // Get orders based on status
        try {
            if ($status) {
                $stmt = $this->db->prepare("
                    SELECT o.*, u.firstname as UserFirstName, u.lastname as UserLastName, u.email as UserEmail
                    FROM orders o
                    LEFT JOIN users u ON o.user_id = u.id
                    WHERE o.status = ?
                    ORDER BY o.created_at DESC
                ");
                $stmt->execute([$status]);
                $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            } else {
                $stmt = $this->db->prepare("
                    SELECT o.*, u.firstname as UserFirstName, u.lastname as UserLastName, u.email as UserEmail
                    FROM orders o
                    LEFT JOIN users u ON o.user_id = u.id
                    ORDER BY o.created_at DESC
                ");
                $stmt->execute();
                $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
            
            // Debug output
            error_log('Admin Orders Count: ' . count($orders));
            error_log('Status: ' . ($status ?: 'all'));
            error_log('Orders Data: ' . print_r($orders, true));
            
            $this->viewService->render('admin/orders', [
                'title' => 'Manage Orders - Admin',
                'orders' => $orders,
                'status' => $status
            ]);
        } catch (\PDOException $e) {
            error_log('Database error in adminOrders: ' . $e->getMessage());
            $this->viewService->render('admin/orders', [
                'title' => 'Manage Orders - Admin',
                'orders' => [],
                'status' => $status,
                'error' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Admin: Show pending orders
     */
    public function adminPendingOrders()
    {
        // Simply call adminOrders which will detect the status from the URL
        return $this->adminOrders();
    }
    
    /**
     * Admin: Show processing orders
     */
    public function adminProcessingOrders()
    {
        // Simply call adminOrders which will detect the status from the URL
        return $this->adminOrders();
    }
    
    /**
     * Admin: Show shipped orders
     */
    public function adminShippedOrders()
    {
        // Simply call adminOrders which will detect the status from the URL
        return $this->adminOrders();
    }
    
    /**
     * Admin: Show order details
     * 
     * @param int $orderId
     */
    public function adminOrderDetails($orderId)
    {
        // Get order details
        $order = $this->order->getById($orderId);
        
        // Check if order exists
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            header('Location: /admin/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->order->getOrderItems($orderId);
        
        $data = [
            'title' => 'Order Details - Admin',
            'order' => $order,
            'orderItems' => $orderItems
        ];
        
        $this->viewService->render('admin/order_details', $data);
    }
    
    /**
     * Admin: Update order status
     */
  public function updateOrderStatus()
{
    $orderId = $_POST['order_id'] ?? 0;
    $status = $_POST['status'] ?? '';
    $trackingNumber = $_POST['tracking_number'] ?? null;
    
    if (empty($orderId) || empty($status)) {
        $_SESSION['error'] = 'Invalid request';
        header('Location: /admin/orders');
        exit;
    }
    
    // Get the order
    $order = $this->order->getById($orderId);
    
    if (!$order) {
        $_SESSION['error'] = 'Order not found';
        header('Location: /admin/orders');
        exit;
    }
    
    // Prevent updates for delivered or cancelled orders
    if ($order['status'] === 'delivered' || $order['status'] === 'cancelled') {
        $_SESSION['error'] = 'Cannot update status for delivered or cancelled orders';
        header('Location: /admin/orders/' . $orderId);
        exit;
    }
    
    // Update order status
    $updateData = [
        'status' => $status
    ];
    
    if ($trackingNumber !== null) {
        $updateData['tracking_number'] = $trackingNumber;
    }
    
    $success = $this->order->updateStatus($orderId, $updateData);
    
    if ($success) {
        // If status changed to processing or shipped, send notification email
        if ($status === 'processing' || $status === 'shipped') {
            $this->sendOrderStatusUpdateEmail($orderId, $status);
        }
        
        $_SESSION['success'] = 'Order status updated successfully';
    } else {
        $_SESSION['error'] = 'Failed to update order status';
    }
    
    header('Location: /admin/orders/' . $orderId);
    exit;
}

    
    /**
     * Send order confirmation email
     * 
     * @param int $orderId
     */
    private function sendOrderConfirmation($orderId)
    {
        $order = $this->order->getById($orderId);
        $orderItems = $this->order->getOrderItems($orderId);
        
        if (!$order) {
            return false;
        }
        
        $subject = 'Order Confirmation - Order #' . $orderId;
        
        // Build email body
        $body = '<h2>Thank you for your order!</h2>';
        $body .= '<p>Your order #' . $orderId . ' has been received and is being processed.</p>';
        
        $body .= '<h3>Order Summary:</h3>';
        $body .= '<table border="0" cellpadding="5" cellspacing="0" width="100%">';
        $body .= '<tr><th align="left">Product</th><th align="center">Quantity</th><th align="right">Price</th></tr>';
        
        foreach ($orderItems as $item) {
            $body .= '<tr>';
            $body .= '<td>' . htmlspecialchars($item['product_name']) . '</td>';
            $body .= '<td align="center">' . $item['quantity'] . '</td>';
            $body .= '<td align="right">' . number_format($item['product_price'], 2) . '</td>';
            $body .= '</tr>';
        }
        $body .= '<tr><td colspan="2" align="right"><strong>Subtotal:</strong></td><td align="right"> '. number_format($order['total_amount'], 2) . '</td></tr>';
        $body .= '<tr><td colspan="2" align="right"><strong>Shipping:</strong></td><td align="right">' . number_format($order['shipping_cost'], 2) . '</td></tr>';
        $body .= '<tr><td colspan="2" align="right"><strong>Tax:</strong></td><td align="right">' . number_format($order['tax_amount'], 2) . '</td></tr>';
        $body .= '<tr><td colspan="2" align="right"><strong>Total:</strong></td><td align="right">' . number_format($order['total_amount'] + $order['shipping_cost'] + $order['tax_amount'], 2) . '</td></tr>';
        $body .= '</table>';
        
        $body .= '<h3>Shipping Information:</h3>';
        $body .= '<p>' . htmlspecialchars($order['shipping_name']) . '<br>';
        $body .= htmlspecialchars($order['shipping_address_line1']) . '<br>';
        if (!empty($order['shipping_address_line2'])) {
            $body .= htmlspecialchars($order['shipping_address_line2']) . '<br>';
        }
        $body .= htmlspecialchars($order['shipping_city']) . ', ' . htmlspecialchars($order['shipping_state']) . '<br>';
        $body .= htmlspecialchars($order['shipping_country']) . ' ' . htmlspecialchars($order['shipping_postcode']) . '<br>';
        $body .= 'Phone: ' . htmlspecialchars($order['shipping_phone']) . '</p>';
        
        $body .= '<p>Payment Method: Cash on Delivery</p>';
        
        $body .= '<p>Thank you for shopping with us!</p>';
        
        // Send email
        return $this->mailService->send($order['shipping_email'], $subject, $body);
    }
    
    /**
     * Send shipping notification email
     * 
     * @param int $orderId
     * @param string|null $trackingNumber
     */
    private function sendShippingNotification($orderId, $trackingNumber)
    {
        $order = $this->order->getById($orderId);
        
        if (!$order) {
            return false;
        }
        
        $subject = 'Your Order #' . $orderId . ' Has Been Shipped';
        
        // Build email body
        $body = '<h2>Your Order Has Been Shipped!</h2>';
        $body .= '<p>Good news! Your order #' . $orderId . ' has been shipped.</p>';
        
        if ($trackingNumber) {
            $body .= '<p>Tracking Number: <strong>' . htmlspecialchars($trackingNumber) . '</strong></p>';
        }
        
        $body .= '<p>You can track your order status by logging into your account.</p>';
        
        $body .= '<p>Thank you for shopping with us!</p>';
        
        // Send email
        return $this->mailService->send($order['shipping_email'], $subject, $body);
    }
    
    /**
     * Send order status update email
     * 
     * @param int $orderId
     * @param string $status
     */
    private function sendOrderStatusUpdateEmail($orderId, $status)
    {
        $order = $this->order->getById($orderId);
        
        if (!$order) {
            return false;
        }
        
        $subject = 'Order Status Update - Order #' . $orderId;
        
        // Build email body
        $body = '<h2>Your Order Status Has Been Updated!</h2>';
        $body .= '<p>Your order #' . $orderId . ' status has been updated to <strong>' . htmlspecialchars($status) . '</strong>.</p>';
        
        if ($status === 'shipped') {
            $body .= '<p>Your order has been shipped and is on its way to you.</p>';
        } elseif ($status === 'processing') {
            $body .= '<p>Your order is currently being processed and will be shipped soon.</p>';
        }
        
        $body .= '<p>Thank you for shopping with us!</p>';
        
        // Send email
        return $this->mailService->send($order['shipping_email'], $subject, $body);
    }

    /**
     * Admin: Cancel an order
     * 
     * @param int $orderId
     */
    public function adminCancelOrder($orderId)
    {
        // Get the order
        $order = $this->order->getById($orderId);
        
        // Check if order exists
        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            header('Location: /admin/orders');
            exit;
        }
        
        // Update order status to cancelled
        $updateData = [
            'status' => 'cancelled'
        ];
        
        $success = $this->order->updateStatus($orderId, $updateData);
        
        if ($success) {
            // Send cancellation email notification
            $this->sendOrderCancellationEmail($orderId);
            
            $_SESSION['success'] = 'Order has been cancelled successfully';
        } else {
            $_SESSION['error'] = 'Failed to cancel order. Please try again.';
        }
        
        header('Location: /admin/orders/' . $orderId);
        exit;
    }
    
}
