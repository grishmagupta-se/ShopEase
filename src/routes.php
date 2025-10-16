<?php

// Home routes
$router->get('/', ['HomeController', 'index']);

// Authentication routes
$router->get('/register', ['AuthController', 'showRegisterForm']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/login', ['AuthController', 'showLoginForm']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/verify-email/{token}', ['AuthController', 'verifyEmail']); // Make sure this route is defined correctly
$router->get('/resend-verification', ['AuthController', 'showResendVerificationForm']);
$router->post('/resend-verification', ['AuthController', 'resendVerification']);

// Search routes
$router->get('/search', ['SearchController', 'search']);
$router->get('/api/search-suggestions', ['SearchController', 'suggestions']);

// Product routes
$router->get('/products', ['ProductController', 'index']);
$router->get('/product/{id}', ['ProductController', 'show']);

// Category routes
$router->get('/categories', ['CategoryController', 'index']);
$router->get('/category/{id}', ['CategoryController', 'show']);

// Account routes
$router->get('/account', ['AccountController', 'index']);
$router->get('/account/addresses', ['AccountController', 'addresses']);
$router->post('/account/address/add', ['AccountController', 'addAddress']);
$router->post('/account/address/update/{id}', ['AccountController', 'updateAddress']);
$router->get('/account/address/delete/{id}', ['AccountController', 'deleteAddress']);
$router->get('/account/edit', ['AccountController', 'edit']);
$router->post('/account/update', ['AccountController', 'update']);
$router->get('/account/change-password', ['AccountController', 'showChangePasswordForm']);
$router->post('/account/change-password', ['AccountController', 'changePassword']);

// Newsletter subscription
$router->post('/subscribe', ['NewsletterController', 'subscribe']);

// Static pages
$router->get('/about', ['PageController', 'about']);
$router->get('/contact', ['PageController', 'showContactForm']);
$router->post('/contact', ['PageController', 'submitContactForm']);
$router->get('/terms', ['PageController', 'terms']);
$router->get('/privacy', ['PageController', 'privacy']);

// Admin routes - updated to match the application's routing style
$router->get('/admin', ['AdminController', 'dashboard']);
$router->post('/admin/save-category', ['AdminController', 'saveCategory']);
$router->get('/admin/delete-category/{id}', ['AdminController', 'deleteCategory']);
$router->post('/admin/save-product', ['AdminController', 'saveProduct']);
$router->get('/admin/delete-product/{id}', ['AdminController', 'deleteProduct']);
$router->get('/admin/logout', 'AdminController@logout');


// Cart routes
$router->get('/cart', ['CartController', 'index']);
$router->post('/cart/add', ['CartController', 'addToCart']);
$router->post('/cart/update-quantity', ['CartController', 'updateQuantity']);
$router->get('/cart/remove/{id}', ['CartController', 'removeItem']);
$router->get('/cart/clear', ['CartController', 'clearCart']);
$router->get('/cart/checkout', ['CartController', 'checkout']);
$router->get('/api/cart/count', ['CartController', 'getCartCount']);
$router->get('/cart/count', ['CartController', 'count']); // Add this route for cart count

// Customer order routes - FIXED FORMAT
$router->get('/checkout', ['OrderController', 'checkout']);
$router->post('/order/place', ['OrderController', 'placeOrder']);
$router->get('/order/confirmation/{id}', ['OrderController', 'confirmation']);
$router->get('/account/orders', ['OrderController', 'orderHistory']);
$router->get('/account/orders/{id}', ['OrderController', 'orderDetails']);
$router->post('/order/cancel', ['OrderController', 'cancelOrder']);

// Admin order routes - REORDERED to fix the routing conflict
$router->get('/admin/orders/pending', ['OrderController', 'adminPendingOrders']);
$router->get('/admin/orders/processing', ['OrderController', 'adminProcessingOrders']);
$router->get('/admin/orders/shipped', ['OrderController', 'adminShippedOrders']);
$router->get('/admin/orders', ['OrderController', 'adminAllOrders']);
$router->get('/admin/orders/{id}', ['OrderController', 'adminOrderDetails']);
$router->post('/admin/orders/update-status', ['OrderController', 'updateOrderStatus']);
$router->get('/admin/orders/{id}/cancel', ['OrderController', 'adminCancelOrder']);
