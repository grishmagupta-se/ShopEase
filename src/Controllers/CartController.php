<?php
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\ViewService;

class CartController
{
    protected $cart;
    protected $product;
    protected $viewService;
    
    public function __construct()
    {
        global $db;
        $this->cart = new Cart($db);
        $this->product = new Product($db);
        $this->viewService = new ViewService();
        
        // Check if user is logged in for cart operations
        if (!isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] !== 'GET') {
            $_SESSION['error'] = 'Please login to manage your cart.';
            header('Location: /login');
            exit;
        }
    }
    
    /**
     * Display the cart page
     */
    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $cartItems = [];
        $cartTotal = 0;
        
        if ($userId) {
            $cartItems = $this->cart->getCartItems($userId);
            $cartTotal = $this->cart->getCartTotal($userId);
        }
        
        $data = [
            'title' => 'Shopping Cart - ShoppingApp',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('cart/index', $data);
    }
    
    /**
     * Add a product to the cart
     */
    public function addToCart()
    {
        $userId = $_SESSION['user_id'];
        $productId = $_POST['product_id'] ?? null;
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if (!$productId || $quantity <= 0) {
            $_SESSION['error'] = 'Invalid product or quantity.';
            header('Location: /cart');
            exit;
        }
        
        // Validate product exists
        $product = $this->product->findById($productId);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header('Location: /cart');
            exit;
        }
        
        $success = $this->cart->addItem($userId, $productId, $quantity);
        
        if ($success) {
            $_SESSION['success'] = 'Product added to cart.';
        } else {
            $_SESSION['error'] = 'Failed to add product to cart.';
        }
        
        // Redirect back to the referring page or product page
        $referer = $_SERVER['HTTP_REFERER'] ?? '/products';
        header('Location: ' . $referer);
        exit;
    }
    
    /**
     * Update cart item quantity
     */
    public function updateQuantity()
    {
        $userId = $_SESSION['user_id'];
        $itemId = $_POST['item_id'] ?? null;
        $quantity = (int)($_POST['quantity'] ?? 0);
        
        if (!$itemId) {
            $_SESSION['error'] = 'Invalid cart item.';
            header('Location: /cart');
            exit;
        }
        
        $success = $this->cart->updateItemQuantity($userId, $itemId, $quantity);
        
        if ($success) {
            $_SESSION['success'] = 'Cart updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update cart.';
        }
        
        header('Location: /cart');
        exit;
    }
    
    /**
     * Remove an item from the cart
     */
    public function removeItem($itemId)
    {
        $userId = $_SESSION['user_id'];
        
        $success = $this->cart->removeItem($userId, $itemId);
        
        if ($success) {
            $_SESSION['success'] = 'Item removed from cart.';
        } else {
            $_SESSION['error'] = 'Failed to remove item from cart.';
        }
        
        header('Location: /cart');
        exit;
    }
    
    /**
     * Clear the entire cart
     */
    public function clearCart()
    {
        $userId = $_SESSION['user_id'];
        
        $success = $this->cart->clearCart($userId);
        
        if ($success) {
            $_SESSION['success'] = 'Cart cleared successfully.';
        } else {
            $_SESSION['error'] = 'Failed to clear cart.';
        }
        
        header('Location: /cart');
        exit;
    }
    
    /**
     * Get cart count for AJAX requests
     */
    public function count()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $count = 0;
        
        if ($userId) {
            $count = $this->cart->getItemCount($userId);
        }
        
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
        exit;
    }
    
    /**
     * Proceed to checkout
     */
    public function checkout()
    {
        $userId = $_SESSION['user_id'];
        $cartItems = $this->cart->getCartItems($userId);
        $cartTotal = $this->cart->getCartTotal($userId);
        
        if (empty($cartItems)) {
            $_SESSION['error'] = 'Your cart is empty.';
            header('Location: /cart');
            exit;
        }
        
        $data = [
            'title' => 'Checkout - ShoppingApp',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'isLoggedIn' => true,
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('cart/checkout', $data);
    }
}
