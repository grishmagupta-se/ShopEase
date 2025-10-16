<?php
namespace App\Controllers;

use App\Services\ViewService;
use App\Models\Product;
use App\Models\Category;
use App\Services\MediaService;

class ProductController
{
    protected $viewService;
    protected $product;
    protected $category;
    protected $mediaService;
    
    public function __construct()
    {
        global $db;
        $this->viewService = new ViewService();
        $this->product = new Product();
        $this->category = new Category();
        $this->mediaService = new MediaService();
    }
    
    /**
     * Display all products
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12; // Products per page
        $offset = ($page - 1) * $limit;
        
        // Apply price filter if set
        $minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : null;
        $maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : null;
        
        $products = $this->product->getAllProducts($limit, $offset);
        $totalProducts = $this->product->countAllProducts();
        $totalPages = ceil($totalProducts / $limit);
        
        // Get all categories for the filter sidebar
        $categories = $this->category->getAllCategories();
        
        $data = [
            'title' => 'All Products - ShoppingApp',
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'mediaService' => $this->mediaService
        ];
        
        $this->viewService->render('products/index', $data);
    }
    /**
     * Display a single product
     */
 public function show($id)
 {
     $product = $this->product->getProductById($id);
     
     if (!$product) {
         $_SESSION['error'] = 'Product not found.';
         header('Location: /products');
         return;
     }
     
     // Get product images if any
     $productImages = $this->product->getProductImages($id);
     
     // Get related products
     $relatedProducts = $this->product->getRelatedProducts($id, $product['ProductCategoryID'] ?? null, 4);
     
     $data = [
         'title' => $product['ProductName'] . ' - ShoppingApp',
         'product' => $product,
         'productImages' => $productImages,
         'relatedProducts' => $relatedProducts,
         'mediaService' => $this->mediaService
     ];
     
     $this->viewService->render('products/show', $data);
 };
    
    /**
     * Search for products
     */
    public function search()
    {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            return $this->viewService->render('search/results', [
                'title' => 'Search Results - ShoppingApp',
                'query' => '',
                'error' => 'Please enter a search term',
                'products' => [],
                'mediaService' => $this->mediaService
            ]);
        }
        
        try {
            // Use the Product model instead of direct DB query
            $products = $this->product->searchProducts($query);
            
            return $this->viewService->render('search/results', [
                'title' => 'Search Results for "' . htmlspecialchars($query) . '" - ShoppingApp',
                'query' => $query,
                'products' => $products,
                'mediaService' => $this->mediaService
            ]);
        } catch (\Exception $e) {
            return $this->viewService->render('search/results', [
                'title' => 'Search Results - ShoppingApp',
                'query' => $query,
                'error' => 'An error occurred while searching. Please try again.',
                'products' => [],
                'mediaService' => $this->mediaService
            ]);
        }
    }
    
    /**
     * Filter products by category
     */
    public function byCategory($categoryId)
    {
        $category = $this->category->getCategoryById($categoryId);
        
        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            header('Location: /products');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12; // Products per page
        $offset = ($page - 1) * $limit;
        
        $products = $this->product->getProductsByCategory($categoryId, $limit, $offset);
        $totalProducts = $this->product->countProductsByCategory($categoryId);
        $totalPages = ceil($totalProducts / $limit);
        
        // Get all categories for the filter sidebar
        $categories = $this->category->getAllCategories();
        
        $data = [
            'title' => htmlspecialchars($category['CategoryName']) . ' - ShoppingApp',
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'mediaService' => $this->mediaService
        ];
        
        $this->viewService->render('categories/show', $data);
    }
}