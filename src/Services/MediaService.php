<?php

namespace App\Services;

class MediaService
{
    /**
     * Upload a file to the specified directory
     * 
     * @param array $file The uploaded file ($_FILES array element)
     * @param string $directory The target directory (relative to public directory)
     * @return string|false The relative path to the uploaded file or false on failure
     */
    public function uploadFile($file, $directory)
    {
        // Validate file
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        
        // Create directory if it doesn't exist
        $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/' . $directory;
        if (!is_dir($targetDir)) {
            if (!mkdir($targetDir, 0755, true)) {
                return false;
            }
        }
        
        // Generate unique filename
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid() . '_' . time() . '.' . $fileExtension;
        $targetPath = $targetDir . '/' . $newFilename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $directory . '/' . $newFilename;
        }
        
        return false;
    }
    
    /**
     * Get the URL for a media file
     * 
     * @param string|null $path The relative path to the file
     * @param string $default Default image if path is empty or null
     * @return string The URL to the file
     */
    public function getFileUrl($path = null, string $default = '/assets/images/product-placeholder.jpg'): string
    {
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/";
        
        if (empty($path)) {
            return $baseUrl . ltrim($default, '/');
        }
        
        // Check if it's already a full URL
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        
        // Remove leading slash if present
        if (is_string($path) && strlen($path) > 0 && $path[0] === '/') {
            $path = substr($path, 1);
        }
        
        return $baseUrl . $path;
    }

    /**
     * Get product image upload path
     * 
     * @param int $productId Product ID for organizing files
     * @return string Directory path for product images
     */
    public function getProductImagePath(int $productId): string
    {
        return 'uploads/products/' . $productId;
    }

    /**
     * Get category image upload path
     * 
     * @param int $categoryId Category ID for organizing files
     * @return string Directory path for category images
     */
    public function getCategoryImagePath(int $categoryId): string
    {
        return 'uploads/categories/' . $categoryId;
    }

    /**
     * Create a simple admin interface for managing products and categories
     * 
     * @param array $data Additional data to pass to the admin view
     * @return string HTML content for the admin interface
     */
    public function generateAdminInterface(array $data = []): string
    {
        // Get database connection
        global $db;
        
        // Fetch categories
        $categories = $db->query("SELECT * FROM productcategories ORDER BY CategoryName")->fetchAll();
        
        // Fetch products with category names
        $products = $db->query(
            "SELECT p.*, c.CategoryName 
             FROM products p
             LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
             ORDER BY p.ProductID DESC"
        )->fetchAll();
        
        // Combine with passed data
        $viewData = array_merge([
            'categories' => $categories,
            'products' => $products,
            'mediaService' => $this
        ], $data);
        
        // Start output buffering to capture HTML
        ob_start();
        
        // Include the admin template
        include __DIR__ . '/../Views/admin/dashboard.php';
        
        // Return the captured HTML
        return ob_get_clean();
    }

    /**
     * Delete a file
     * 
     * @param string $path Relative path to the file
     * @return bool True on success, false on failure
     */
    public function deleteFile($path)
    {
        $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($path, '/');
        
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }
}