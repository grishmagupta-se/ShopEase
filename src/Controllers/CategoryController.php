<?php
namespace App\Controllers;

use App\Services\ViewService;
use App\Services\MediaService;
use App\Models\Category;
use App\Models\Product;

class CategoryController
{
    protected $viewService;
    protected $mediaService;
    protected $category;
    protected $product;
    
    public function __construct()
    {
        global $db;
        $this->viewService = new ViewService();
        $this->mediaService = new MediaService();
        $this->category = new Category($db);
        $this->product = new Product($db);
    }
    
    /**
     * Display all categories
     */
    public function index()
    {
        $categories = $this->category->getAllCategories();
        
        $data = [
            'title' => 'Categories - ShoppingApp',
            'categories' => $categories,
            'mediaService' => $this->mediaService
        ];
        
        $this->viewService->render('categories/index', $data);
    }
    
    /**
     * Display products in a specific category
     */
    public function show($id)
    {
        $category = $this->category->getCategoryById($id);
        
        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            header('Location: /products');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12; // Products per page
        $offset = ($page - 1) * $limit;
        
        $products = $this->product->getProductsByCategory($id, $limit, $offset);
        $totalProducts = $this->product->countProductsByCategory($id);
        $totalPages = ceil($totalProducts / $limit);
        
        $data = [
            'title' => $category['CategoryName'] . ' - ShoppingApp',
            'category' => $category,
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'mediaService' => $this->mediaService
        ];
        
        $this->viewService->render('categories/show', $data);
    }
}