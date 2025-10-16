<?php
namespace App\Models;

class Address
{
    protected $db;
    
    public function __construct($db)
    {
        $this->db = $db;
    }
    
    public function getAddressesByUserId($userId)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM addresses 
                WHERE user_id = :user_id 
                ORDER BY is_default DESC, id ASC
            ");
            $stmt->execute([':user_id' => $userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }
    
    public function getAddressById($id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM addresses WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return null;
        }
    }
    
    public function create($data)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO addresses (
                    user_id, address_line1, address_line2, city, state, 
                    country, postcode, phone, is_default
                ) VALUES (
                    :user_id, :address_line1, :address_line2, :city, :state, 
                    :country, :postcode, :phone, :is_default
                )
            ");
            
            return $stmt->execute([
                ':user_id' => $data['user_id'],
                ':address_line1' => $data['address_line1'],
                ':address_line2' => $data['address_line2'],
                ':city' => $data['city'],
                ':state' => $data['state'],
                ':country' => $data['country'],
                ':postcode' => $data['postcode'],
                ':phone' => $data['phone'],
                ':is_default' => $data['is_default']
            ]);
        } catch (\PDOException $e) {
            error_log('Error creating address: ' . $e->getMessage());
            return false;
        }
    }
    
    public function update($data)
    {
        try {
            $stmt = $this->db->prepare("
                UPDATE addresses SET
                    address_line1 = :address_line1,
                    address_line2 = :address_line2,
                    city = :city,
                    state = :state,
                    country = :country,
                    postcode = :postcode,
                    phone = :phone,
                    is_default = :is_default
                WHERE id = :id
            ");
            
            return $stmt->execute([
                ':id' => $data['id'],
                ':address_line1' => $data['address_line1'],
                ':address_line2' => $data['address_line2'],
                ':city' => $data['city'],
                ':state' => $data['state'],
                ':country' => $data['country'],
                ':postcode' => $data['postcode'],
                ':phone' => $data['phone'],
                ':is_default' => $data['is_default']
            ]);
        } catch (\PDOException $e) {
            error_log('Error updating address: ' . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM addresses WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        } catch (\PDOException $e) {
            error_log('Error deleting address: ' . $e->getMessage());
            return false;
        }
    }
    
    public function unsetDefaultForUser($userId)
    {
        try {
            $stmt = $this->db->prepare("
                UPDATE addresses 
                SET is_default = 0 
                WHERE user_id = :user_id AND is_default = 1
            ");
            return $stmt->execute([':user_id' => $userId]);
        } catch (\PDOException $e) {
            error_log('Error unsetting default address: ' . $e->getMessage());
            return false;
        }
    }
}
