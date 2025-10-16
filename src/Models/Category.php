<?php
namespace App\Models;

class Category
{
    protected $db;
    
    public function __construct()
    {
        global $db;
        $this->db = $db;
    }
    
    public function getAllCategories()
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productcategories ORDER BY CategoryName");
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            // If table doesn't exist yet or other error, return empty array
            return [];
        }
    }
    
    public function getCategoryById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productcategories WHERE CategoryID = :id");
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return null;
        }
    }
}