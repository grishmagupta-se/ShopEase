<?php
namespace App\Models;

class Order
{
    protected $db;
    
    public function __construct($db = null)
    {
        if ($db) {
            $this->db = $db;
        } else {
            // Create a new connection if none was provided
            $this->db = new \PDO('mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        }
    }
    
    /**
     * Create a new order
     * 
     * @param array $orderData Order data
     * @return int|false The new order ID or false on failure
     */
    public function create($orderData)
    {
        try {
            $this->db->beginTransaction();
            
            $sql = "INSERT INTO orders (
                    user_id, total_amount, shipping_name, shipping_address_id, 
                    shipping_address_line1, shipping_address_line2, shipping_city, 
                    shipping_state, shipping_country, shipping_postcode, 
                    shipping_phone, shipping_email, shipping_cost, tax_amount, 
                    payment_method, notes
                ) VALUES (
                    :user_id, :total_amount, :shipping_name, :shipping_address_id, 
                    :shipping_address_line1, :shipping_address_line2, :shipping_city, 
                    :shipping_state, :shipping_country, :shipping_postcode, 
                    :shipping_phone, :shipping_email, :shipping_cost, :tax_amount, 
                    :payment_method, :notes
                )";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_id' => $orderData['user_id'],
                ':total_amount' => $orderData['total_amount'],
                ':shipping_name' => $orderData['shipping_name'],
                ':shipping_address_id' => $orderData['shipping_address_id'] ?? null,
                ':shipping_address_line1' => $orderData['shipping_address_line1'],
                ':shipping_address_line2' => $orderData['shipping_address_line2'] ?? '',
                ':shipping_city' => $orderData['shipping_city'],
                ':shipping_state' => $orderData['shipping_state'],
                ':shipping_country' => $orderData['shipping_country'],
                ':shipping_postcode' => $orderData['shipping_postcode'],
                ':shipping_phone' => $orderData['shipping_phone'],
                ':shipping_email' => $orderData['shipping_email'],
                ':shipping_cost' => $orderData['shipping_cost'] ?? 0,
                ':tax_amount' => $orderData['tax_amount'] ?? 0,
                ':payment_method' => $orderData['payment_method'] ?? 'cod',
                ':notes' => $orderData['notes'] ?? ''
            ]);
            
            $orderId = $this->db->lastInsertId();
            $this->db->commit();
            
            return $orderId;
        } catch (\PDOException $e) {
            $this->db->rollBack();
            error_log("Order creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Add order items
     * 
     * @param int $orderId
     * @param array $items Array of items
     * @return bool
     */
    public function addOrderItems($orderId, $items)
    {
        try {
            $this->db->beginTransaction();
            
            $stmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($items as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['name'],
                    $item['price'],
                    $item['quantity'],
                    $subtotal
                ]);
            }
            
            $this->db->commit();
            return true;
        } catch (\PDOException $e) {
            $this->db->rollBack();
            error_log('Error adding order items: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get order by ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT o.*, 
                       u.firstname as UserFirstName, u.lastname as UserLastName, u.email as UserEmail
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = ?
            ");
            
            $stmt->execute([$id]);
            $order = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            // Debug logging
            error_log("Order getById($id) result: " . ($order ? 'Found' : 'Not found'));
            if ($order) {
                error_log("Order data: " . print_r($order, true));
            }
            
            return $order;
        } catch (\PDOException $e) {
            error_log("Database error in Order::getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get order items
     * 
     * @param int $orderId
     * @return array
     */
    public function getOrderItems($orderId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT oi.*, p.ProductName as product_name, p.ProductImage
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.ProductID
                WHERE oi.order_id = ?
            ");
            
            $stmt->execute([$orderId]);
            $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Debug logging
            error_log("Order items for order $orderId: " . count($items));
            
            return $items;
        } catch (\PDOException $e) {
            error_log("Database error in Order::getOrderItems: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get orders by user ID
     * 
     * @param int $userId
     * @return array
     */
    public function getByUserId($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM orders 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            
            $stmt->execute([$userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error getting user orders: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all orders (for admin)
     * 
     * @return array
     */
    public function getAll()
    {
        try {
            $stmt = $this->db->prepare("
                SELECT o.*, u.firstname as UserFirstName, u.lastname as UserLastName, u.email as UserEmail
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC
            ");
            
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error getting all orders: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Update order status
     * 
     * @param int $id
     * @param array|string $data Status or array of data to update
     * @return bool
     */
    public function updateStatus($id, $data)
    {
        try {
            // If $data is a string, treat it as just the status
            if (is_string($data)) {
                $params = [
                    ':id' => $id,
                    ':status' => $data
                ];
                
                $sql = "UPDATE orders SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            } else {
                // Otherwise, it's an array of data to update
                $params = [':id' => $id];
                $updates = [];
                
                foreach ($data as $key => $value) {
                    $paramKey = ':' . $key;
                    $updates[] = "$key = $paramKey";
                    $params[$paramKey] = $value;
                }
                
                $sql = "UPDATE orders SET " . implode(', ', $updates) . ", updated_at = CURRENT_TIMESTAMP WHERE id = :id";
            }
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (\PDOException $e) {
            error_log("Error updating order status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get orders by status
     * 
     * @param string $status
     * @return array
     */
    public function getByStatus($status)
    {
        try {
            $sql = "SELECT o.*, u.UserFirstName, u.UserLastName, u.UserEmail 
                    FROM orders o
                    JOIN users u ON o.user_id = u.UserID
                    WHERE o.status = :status
                    ORDER BY o.created_at ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);
            
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error getting orders by status: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count orders by status
     * 
     * @param string $status
     * @return int
     */
    public function countByStatus($status)
    {
        try {
            $sql = "SELECT COUNT(*) FROM orders WHERE status = :status";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':status' => $status]);
            
            return (int) $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Error counting orders by status: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get recent orders (for admin dashboard)
     * 
     * @param int $limit
     * @return array
     */
    public function getRecent($limit = 5)
    {
        try {
            $sql = "SELECT o.*, u.UserFirstName, u.UserLastName, u.UserEmail 
                    FROM orders o
                    JOIN users u ON o.user_id = u.UserID
                    ORDER BY o.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Error getting recent orders: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get total sales amount
     * 
     * @return float
     */
    public function getTotalSales()
    {
        try {
            $sql = "SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return (float) $stmt->fetchColumn() ?: 0.00;
        } catch (\PDOException $e) {
            error_log("Error calculating total sales: " . $e->getMessage());
            return 0.00;
        }
    }
    
    /**
     * Get available shipping methods
     * 
     * @return array
     */
    public function getShippingMethods()
    {
        return [
            'standard' => [
                'name' => 'Standard Shipping',
                'price' => 5.99,
                'description' => 'Delivery in 5-7 business days'
            ],
            'express' => [
                'name' => 'Express Shipping',
                'price' => 12.99,
                'description' => 'Delivery in 2-3 business days'
            ],
            'overnight' => [
                'name' => 'Overnight Shipping',
                'price' => 19.99,
                'description' => 'Next business day delivery'
            ]
        ];
    }

    
}