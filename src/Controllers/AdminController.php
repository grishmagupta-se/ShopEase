<?php

namespace App\Controllers;
use PDO;
use App\Services\MediaService;
use App\Services\ViewService;

class AdminController
{
    protected $mediaService;
    protected $viewService;
    protected $db;
    
    public function __construct()
    {
        global $db;
        $this->db = $db;
        $this->mediaService = new MediaService();
        $this->viewService = new ViewService();
        
        // Admin authentication check removed as requested
    }
    
    /**
     * Show admin dashboard
     */
    public function dashboard()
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
        
        // Fetch order statistics
        $pendingOrdersCount = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch()['count'] ?? 0;
        $processingOrdersCount = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'processing'")->fetch()['count'] ?? 0;
        $shippedOrdersCount = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'shipped'")->fetch()['count'] ?? 0;
        $totalOrdersCount = $db->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'] ?? 0;
        
        // Fetch recent orders
        $recentOrders = $db->query(
            "SELECT o.*, u.firstname as UserFirstName, u.lastname as UserLastName
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             ORDER BY o.created_at DESC
             LIMIT 10"
        )->fetchAll();
        
        $data = [
            'title' => 'Admin Dashboard - ShoppingApp',
            'categories' => $categories,
            'products' => $products,
            'pendingOrdersCount' => $pendingOrdersCount,
            'processingOrdersCount' => $processingOrdersCount,
            'shippedOrdersCount' => $shippedOrdersCount,
            'totalOrdersCount' => $totalOrdersCount,
            'recentOrders' => $recentOrders,
            'mediaService' => $this->mediaService
        ];
        
        $this->viewService->render('admin/dashboard', $data);
    }
    
    /**
     * Save a category
     */
    public function saveCategory()
    {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $categoryId = $_POST['category_id'] ?? null;
        
        if (empty($name)) {
            $_SESSION['error'] = 'Category name is required';
            header('Location: /admin');
            exit;
        }
        
        // Validate category description
    if (strlen($description) < 10 || strlen($description) > 100) {
        $_SESSION['error'] = 'Category description must be between 10 and 100 words';
        header('Location: /admin');
        exit;
    }

    // Handle image upload if present
    $imagePath = null;
    if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $allowedMimeTypes = ['image/jpeg', 'image/png'];

        if (!in_array($file['type'], $allowedMimeTypes)) {
            $_SESSION['error'] = 'Invalid image format. Only JPG and PNG are allowed';
            header('Location: /admin');
            exit;
        }

        $imagePath = $this->mediaService->uploadFile($file, 'uploads/categories');

        if (!$imagePath) {
            $_SESSION['error'] = 'Failed to upload image';
            header('Location: /admin');
            exit;
        }
    } else {
        $imagePath = null;
    }

    // Update or insert category
    if ($categoryId) {
        // Update existing category
        if ($imagePath) {
            $stmt = $this->db->prepare("UPDATE productcategories SET CategoryName = ?, CategoryDescription = ?, CategoryImage = ? WHERE CategoryID = ?");
            $stmt->execute([$name, $description, $imagePath, $categoryId]);
        } else {
            $stmt = $this->db->prepare("UPDATE productcategories SET CategoryName = ?, CategoryDescription = ? WHERE CategoryID = ?");
            $stmt->execute([$name, $description, $categoryId]);
        }
        $_SESSION['success'] = 'Category updated successfully';
    } else {
        // Insert new category
        if ($imagePath) {
            $stmt = $this->db->prepare("INSERT INTO productcategories (CategoryName, CategoryDescription, CategoryImage) VALUES (?, ?, ?)");
            $stmt->execute([$name, $description, $imagePath]);
        } else {
            $stmt = $this->db->prepare("INSERT INTO productcategories (CategoryName, CategoryDescription) VALUES (?, ?)");
            $stmt->execute([$name, $description]);
        }
        $_SESSION['success'] = 'Category added successfully';
    }

    header('Location: /admin');
    exit;
}
    
    /**
     * Delete a category
     */
    public function deleteCategory($id)
{
    if (empty($id)) {
        $_SESSION['error'] = 'Invalid category ID';
        header('Location: /admin');
        exit;
    }

    try {
        // Prepare statement
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE ProductCategoryID = ?");
        $stmt->execute([$id]);
        $productCount = $stmt->fetchColumn();

        if ($productCount > 0) {
            $_SESSION['error'] = 'Cannot delete category with associated products';
            header('Location: /admin');
            exit;
        }

        // Delete the category
        $stmt = $this->db->prepare("DELETE FROM productcategories WHERE CategoryID = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = 'Category deleted successfully';
    } catch (\PDOException $e) {
        $_SESSION['error'] = 'Failed to delete category: ' . $e->getMessage();
    }

    header('Location: /admin');
    exit;
}
    /**
     * Save a product
     */
    public function saveProduct()
    {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $salePrice = !empty($_POST['sale_price']) ? $_POST['sale_price'] : null;
        $categoryId = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
        $sku = $_POST['sku'] ?? '';
        $stock = $_POST['stock'] ?? 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $productId = $_POST['product_id'] ?? null;

          // Validate sale price
        if ($salePrice && $salePrice >= $price) {
        $_SESSION['error'] = 'Sale price should be less than the product price';
        header('Location: /admin');
        exit;
    }
   // Validate product name
        if (empty($name)) {
            $_SESSION['error'] = 'Product name is required';
            header('Location: /admin');
            exit;
        }
        
         // Validate product description
    if (strlen($description) < 10 || strlen($description) > 100) {
        $_SESSION['error'] = 'Product description must be between 10 and 100 words';
        header('Location: /admin');
        exit;
    }

        // Handle image upload if present
        $imagePath = null;

if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['image'];
    $allowedMimeTypes = ['image/jpeg', 'image/png'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Failed to upload image';
        header('Location: /admin');
        exit;
    }

    if (!in_array($file['type'], $allowedMimeTypes)) {
        $_SESSION['error'] = 'Invalid image format. Only JPG and PNG are allowed';
        header('Location: /admin');
        exit;
    }

    $imagePath = $this->mediaService->uploadFile($file, 'uploads/products');

    if (!$imagePath) {
        $_SESSION['error'] = 'Failed to upload image';
        header('Location: /admin');
        exit;
    }
}

        
        // Update or insert product
        if ($productId) {
            // Update existing product
            if ($imagePath) {
                $stmt = $this->db->prepare("UPDATE products SET 
                          ProductName = ?, ProductDescription = ?, ProductPrice = ?, 
                          ProductSalePrice = ?, ProductCategoryID = ?, ProductSKU = ?,
                          ProductStock = ?, ProductLive = ?, ProductImage = ?
                          WHERE ProductID = ?");
                $stmt->execute([
                    $name, $description, $price, 
                    $salePrice, $categoryId, $sku,
                    $stock, $isActive, $imagePath, $productId
                ]);
            } else {
                $stmt = $this->db->prepare("UPDATE products SET 
                          ProductName = ?, ProductDescription = ?, ProductPrice = ?, 
                          ProductSalePrice = ?, ProductCategoryID = ?, ProductSKU = ?,
                          ProductStock = ?, ProductLive = ?
                          WHERE ProductID = ?");
                $stmt->execute([
                    $name, $description, $price, 
                    $salePrice, $categoryId, $sku,
                    $stock, $isActive, $productId
                ]);
            }
            $_SESSION['success'] = 'Product updated successfully';
        } else {
            // Insert new product
            if ($imagePath) {
                $stmt = $this->db->prepare("INSERT INTO products (
                          ProductName, ProductDescription, ProductPrice, ProductSalePrice, 
                          ProductCategoryID, ProductSKU, ProductStock, ProductLive, ProductImage)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $name, $description, $price, $salePrice,
                    $categoryId, $sku, $stock, $isActive, $imagePath
                ]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO products (
                          ProductName, ProductDescription, ProductPrice, ProductSalePrice, 
                          ProductCategoryID, ProductSKU, ProductStock, ProductLive)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $name, $description, $price, $salePrice,
                    $categoryId, $sku, $stock, $isActive
                ]);
            }
            $_SESSION['success'] = 'Product added successfully';
        }
        
        header('Location: /admin');
        exit;
    }
    
    /**
     * Delete a product
     */
public function deleteProduct($productId)
{
    if (empty($productId)) {
        $_SESSION['error'] = 'Invalid product ID';
        header('Location: /admin');
        exit;
    }

    try {
        $query = "DELETE FROM products WHERE ProductID = :id";
        $statement = $this->db->prepare($query);
        $statement->bindParam(':id', $productId, PDO::PARAM_INT);
        $statement->execute();

        $_SESSION['success'] = 'Product deleted successfully';
    } catch (\PDOException $e) {
        $_SESSION['error'] = 'Failed to delete product: ' . $e->getMessage();
    }

    header('Location: /admin'); // redirect to admin page
    exit;
}

}