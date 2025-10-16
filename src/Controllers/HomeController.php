<?php
namespace App\Controllers;

use App\Services\ViewService;
use App\Models\Product;
use App\Models\Category;

class HomeController
{
    protected $viewService;
    protected $productModel;
    protected $categoryModel;
    
    public function __construct()
    {
        $this->viewService = new ViewService();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }
    
    public function index()
    {
        // Check if user is logged in
        $isLoggedIn = isset($_SESSION['user_id']);
        
        // Get featured products (you'll need to implement this in the Product model)
        $featuredProducts = $this->productModel->getFeaturedProducts() ?? [];
        
        // Get categories (you'll need to implement this in the Category model)
        $categories = $this->categoryModel->getAllCategories() ?? [];
        
        // Prepare data for the view
        $data = [
            'title' => 'Home - ShoppingApp',
            'isLoggedIn' => $isLoggedIn,
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ];
        
        if ($isLoggedIn) {
            $data['userName'] = $_SESSION['user_name'];
        }
        
        // Render the home view with data
        $this->viewService->render('home', $data);
    }
}