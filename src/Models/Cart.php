<?php
namespace App\Models;

class Cart
{
    protected $db;
    
    public function __construct()
    {
        global $db;
        $this->db = $db;
    }
    
    /**
     * Get all cart items for a user
     * 
     * @param int $userId
     * @return array
     */
    public function getCartItems($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT ci.*, p.ProductName as name, p.ProductPrice as price, 
                       p.ProductSalePrice as sale_price, p.ProductImage as image_url,
                       (CASE WHEN p.ProductSalePrice > 0 THEN p.ProductSalePrice ELSE p.ProductPrice END * ci.quantity) as subtotal
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.ProductID
                WHERE ci.user_id = :user_id
            ");
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log('Error getting cart items: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Add an item to the cart
     * 
     * @param int $userId
     * @param int $productId
     * @param int $quantity
     * @return bool
     */
    public function addItem($userId, $productId, $quantity = 1)
    {
        try {
            // Check if product exists
            $productStmt = $this->db->prepare("SELECT ProductID FROM products WHERE ProductID = :id");
            $productStmt->execute(['id' => $productId]);
            if (!$productStmt->fetch()) {
                return false; // Product doesn't exist
            }
            
            // Check if item already exists in cart
            $stmt = $this->db->prepare("
                SELECT id, quantity FROM cart_items 
                WHERE user_id = :user_id AND product_id = :product_id
            ");
            $stmt->execute([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            $existingItem = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if ($existingItem) {
                // Update quantity if item exists
                $newQuantity = $existingItem['quantity'] + $quantity;
                $updateStmt = $this->db->prepare("
                    UPDATE cart_items 
                    SET quantity = :quantity 
                    WHERE id = :id
                ");
                return $updateStmt->execute([
                    'quantity' => $newQuantity,
                    'id' => $existingItem['id']
                ]);
            } else {
                // Insert new item
                $insertStmt = $this->db->prepare("
                    INSERT INTO cart_items (user_id, product_id, quantity)
                    VALUES (:user_id, :product_id, :quantity)
                ");
                return $insertStmt->execute([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }
        } catch (\PDOException $e) {
            error_log('Error adding item to cart: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update cart item quantity
     * 
     * @param int $userId
     * @param int $itemId
     * @param int $quantity
     * @return bool
     */
    public function updateItemQuantity($userId, $itemId, $quantity)
    {
        try {
            if ($quantity <= 0) {
                // If quantity is 0 or negative, remove the item
                return $this->removeItem($userId, $itemId);
            }
            
            $stmt = $this->db->prepare("
                UPDATE cart_items 
                SET quantity = :quantity 
                WHERE id = :id AND user_id = :user_id
            ");
            return $stmt->execute([
                'quantity' => $quantity,
                'id' => $itemId,
                'user_id' => $userId
            ]);
        } catch (\PDOException $e) {
            error_log('Error updating cart item: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Remove an item from the cart
     * 
     * @param int $userId
     * @param int $itemId
     * @return bool
     */
    public function removeItem($userId, $itemId)
    {
        try {
            $stmt = $this->db->prepare("
                DELETE FROM cart_items 
                WHERE id = :id AND user_id = :user_id
            ");
            return $stmt->execute([
                'id' => $itemId,
                'user_id' => $userId
            ]);
        } catch (\PDOException $e) {
            error_log('Error removing cart item: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Clear all items from a user's cart
     * 
     * @param int $userId
     * @return bool
     */
    public function clearCart($userId)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM cart_items WHERE user_id = :user_id");
            return $stmt->execute(['user_id' => $userId]);
        } catch (\PDOException $e) {
            error_log('Error clearing cart: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get the total number of items in a user's cart
     * 
     * @param int $userId
     * @return int
     */
    public function getItemCount($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT SUM(quantity) FROM cart_items WHERE user_id = :user_id
            ");
            $stmt->execute(['user_id' => $userId]);
            return (int) $stmt->fetchColumn() ?: 0;
        } catch (\PDOException $e) {
            error_log('Error getting cart count: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Calculate the cart total
     * 
     * @param int $userId
     * @return float
     */
    public function getCartTotal($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT SUM(CASE WHEN p.ProductSalePrice > 0 THEN p.ProductSalePrice ELSE p.ProductPrice END * ci.quantity) as total
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.ProductID
                WHERE ci.user_id = :user_id
            ");
            $stmt->execute(['user_id' => $userId]);
            return (float) $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log('Error calculating cart total: ' . $e->getMessage());
            return 0;
        }
    }
}
