<?php
namespace App\Controllers;

use App\Models\Product;
use App\Services\ViewService;
use App\Services\MediaService;

class SearchController
{
    protected $viewService;
    protected $productModel;
    protected $mediaService;
    
    public function __construct()
    {
        $this->viewService = new ViewService();
        $this->productModel = new Product();
        $this->mediaService = new MediaService();
    }
    
    /**
     * Display search results page
     */
    public function search()
    {
        // Enable error reporting for debugging
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        
        $query = $_GET['q'] ?? '';
        error_log("Search query: " . $query);
        
        if (empty($query) || strlen($query) < 3) {
            echo $this->viewService->render('search/results', [
                'title' => 'Search Results - ShoppingApp',
                'query' => $query,
                'error' => 'Please enter at least 3 characters to search',
                'products' => [],
                'mediaService' => $this->mediaService
            ]);
            return;
        }
        
        try {
            // Use the Product model to search products
            $products = $this->productModel->searchProducts($query);
            error_log("Found " . count($products) . " products for query: " . $query);
            
            // Render the search results view
            echo $this->viewService->render('search/results', [
                'title' => 'Search Results for "' . htmlspecialchars($query) . '" - ShoppingApp',
                'query' => $query,
                'products' => $products,
                'mediaService' => $this->mediaService
            ]);
            
            // Important: Return after rendering to prevent further execution
            return;
            
        } catch (\Exception $e) {
            error_log("Search error: " . $e->getMessage());
            echo $this->viewService->render('search/results', [
                'title' => 'Search Results - ShoppingApp',
                'query' => $query,
                'error' => 'An error occurred while searching. Please try again.',
                'products' => [],
                'mediaService' => $this->mediaService
            ]);
            
            // Important: Return after rendering to prevent further execution
            return;
        }
    }
    
    /**
     * API endpoint for search suggestions
     */
    public function suggestions()
    {
        // Get search query
        $query = $_GET['q'] ?? '';
        
        // Log the request for debugging
        error_log("Search suggestions request: " . $query);
        
        // Validate minimum query length
        if (strlen($query) < 3) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }
        
        try {
            // Get search suggestions (limit to 5 results)
            $products = $this->productModel->searchProducts($query, 5);
            
            // Log the results
            error_log("Found " . count($products) . " suggestions");
            
            // Format for JSON response
            $suggestions = [];
            foreach ($products as $product) {
                $suggestions[] = [
                    'id' => $product['ProductID'],
                    'name' => $product['ProductName'],
                    'price' => $product['ProductPrice'],
                    'image' => $product['ProductImage'] ?? null
                ];
            }
            
            // Return JSON response
            header('Content-Type: application/json');
            echo json_encode($suggestions);
            
        } catch (\Exception $e) {
            // Log the error
            error_log("Error in search suggestions: " . $e->getMessage());
            
            // Return error response
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['error' => 'An error occurred while fetching suggestions']);
        }
    }
}