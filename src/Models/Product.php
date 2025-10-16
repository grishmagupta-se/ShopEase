<?php
namespace App\Models;

class Product
{
    protected $db;
    
    public function __construct()
    {
        global $db;
        $this->db = $db;
    }
    
    /**
     * Get all products with pagination
     * 
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllProducts($limit = 12, $offset = 0)
    {
        // Convert parameters to integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        $stmt = $this->db->prepare("
            SELECT p.*, c.CategoryName 
            FROM products p
            LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
            WHERE p.ProductLive = 1
            ORDER BY p.ProductID DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Count all active products
     * 
     * @return int
     */
    public function countAllProducts()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM products WHERE ProductLive = 1");
        return $stmt->fetchColumn();
    }
    
    /**
     * Get a product by ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getProductById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.CategoryName 
            FROM products p
            LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
            WHERE p.ProductID = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Find a product by ID (alias for getProductById for compatibility)
     * 
     * @param int $id
     * @return array|false
     */
    public function findById($id)
    {
        return $this->getProductById($id);
    }
    
    /**
     * Get products by category ID
     * 
     * @param int $categoryId
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getProductsByCategory($categoryId, $limit = 12, $offset = 0)
    {
        // Convert parameters to integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        $stmt = $this->db->prepare("
            SELECT p.*, c.CategoryName 
            FROM products p
            LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
            WHERE p.ProductCategoryID = ? AND p.ProductLive = 1
            ORDER BY p.ProductID DESC
            LIMIT $limit OFFSET $offset
        ");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Count products in a category
     * 
     * @param int $categoryId
     * @return int
     */
    public function countProductsByCategory($categoryId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM products 
            WHERE ProductCategoryID = ? AND ProductLive = 1
        ");
        $stmt->execute([$categoryId]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Search products by name or description
     * 
     * @param string $query The search query
     * @param int|null $limit Maximum number of results to return
     * @return array Array of matching products
     */
    public function searchProducts($query, $limit = null)
    {
        // Debug the query
        error_log("Searching for: " . $query);
        
        try {
            $searchTerm = "%" . $query . "%";
            
            if ($limit !== null && is_numeric($limit)) {
                // Use a simpler query with explicit limit value
                $sql = "
                    SELECT p.*, c.CategoryName 
                    FROM products p
                    LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
                    WHERE p.ProductName LIKE ? 
                    OR p.ProductDescription LIKE ?
                    ORDER BY p.ProductName
                    LIMIT ?
                ";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(1, $searchTerm, \PDO::PARAM_STR);
                $stmt->bindParam(2, $searchTerm, \PDO::PARAM_STR);
                $stmt->bindParam(3, $limit, \PDO::PARAM_INT);
            } else {
                // Query without limit
                $sql = "
                    SELECT p.*, c.CategoryName 
                    FROM products p
                    LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
                    WHERE p.ProductName LIKE ? 
                    OR p.ProductDescription LIKE ?
                    ORDER BY p.ProductName
                ";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(1, $searchTerm, \PDO::PARAM_STR);
                $stmt->bindParam(2, $searchTerm, \PDO::PARAM_STR);
            }
            
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Debug the results
            error_log("Found " . count($results) . " results");
            
            return $results;
        } catch (\PDOException $e) {
            // Log the error
            error_log("Search error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Search products by category
     * 
     * @param string $query The search query
     * @param int $categoryId The category ID to filter by
     * @param int|null $limit Maximum number of results to return
     * @return array Array of matching products
     */
    public function searchProductsByCategory($query, $categoryId, $limit = null)
    {
        $sql = "
            SELECT p.*, c.CategoryName 
            FROM products p
            LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
            WHERE (p.ProductName LIKE :query OR p.ProductDescription LIKE :query)
            AND p.ProductCategoryID = :categoryId
            ORDER BY p.ProductName
        ";
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            $searchTerm = "%" . $query . "%";
            $stmt->bindValue(':query', $searchTerm, \PDO::PARAM_STR);
            $stmt->bindValue(':categoryId', $categoryId, \PDO::PARAM_INT);
            
            if ($limit !== null) {
                $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Search by category error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count search results
     * 
     * @param string $query
     * @return int
     */
    public function countSearchResults($query)
    {
        $searchTerm = "%$query%";
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM products 
            WHERE (ProductName LIKE ? OR ProductDescription LIKE ? OR ProductSKU LIKE ?) 
            AND ProductLive = 1
        ");
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchColumn();
    }
    
    /**
     * Get featured products
     * 
     * @param int $limit
     * @return array
     */
    public function getFeaturedProducts($limit = 8)
    {
        // Convert parameter to integer to prevent SQL injection
        $limit = (int)$limit;
        
        $stmt = $this->db->prepare("
            SELECT p.*, c.CategoryName 
            FROM products p
            LEFT JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
            WHERE p.ProductLive = 1
            ORDER BY p.ProductID DESC
            LIMIT $limit
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get related products for a specific product
     * 
     * @param int $productId The ID of the current product
     * @param int|null $categoryId The category ID of the current product
     * @param int $limit Maximum number of related products to return
     * @return array Related products
     */
    public function getRelatedProducts($productId, $categoryId = null, $limit = 4)
    {
        // If no category ID is provided, we can't find related products
        if (!$categoryId) {
            return [];
        }
        
        // Get products from the same category, excluding the current product
        $sql = "SELECT p.*, c.CategoryName 
                FROM products p
                JOIN productcategories c ON p.ProductCategoryID = c.CategoryID
                WHERE p.ProductCategoryID = :categoryId 
                AND p.ProductID != :productId
                AND p.ProductLive = 1
                ORDER BY RAND()
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':categoryId', $categoryId, \PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, \PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get product images
     * 
     * @param int $productId
     * @return array
     */
    public function getProductImages($productId)
    {
        // If you have a separate product_images table, use it
        // For now, we'll just return the main product image
        $product = $this->getProductById($productId);
        
        if ($product && !empty($product['ProductImage'])) {
            return [
                [
                    'id' => 1,
                    'product_id' => $productId,
                    'image_path' => $product['ProductImage'],
                    'is_primary' => 1
                ]
            ];
        }
        
        return [];
    }
}
