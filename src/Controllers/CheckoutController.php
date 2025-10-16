<?php
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Address;
use App\Services\ViewService;

class CheckoutController
{
    protected $cart;
    protected $address;
    protected $viewService;
    
    public function __construct()
    {
        $this->cart = new Cart();
        $this->address = new Address();
        $this->viewService = new ViewService();
    }
    
    public function index()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Please log in to checkout';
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
        
        // Get cart total
        $cartTotal = $this->cart->getCartTotal($userId);
        
        // Get user addresses
        $addresses = $this->address->getAddressesByUserId($userId);
        
        $data = [
            'title' => 'Checkout - ShoppingApp',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'addresses' => $addresses
        ];
        
        $this->viewService->render('checkout/index', $data);
    }
}
