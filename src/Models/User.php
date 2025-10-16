<?php
namespace App\Models;

class User
{
    protected $db;
    
    public function __construct($db)
    {
        $this->db = $db;
    }
    
    // Add this method to fix the error
    public function findById($id)
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log('Error finding user by ID: ' . $e->getMessage());
            return false;
        }
    }
    
    public function findByEmail($email)
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
            $stmt->execute(['email' => $email]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log('Error finding user by email: ' . $e->getMessage());
            return false;
        }
    }
    
    public function create($data)
    {
        // Hash the password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        try {
            $stmt = $this->db->prepare('
                INSERT INTO users (
                    firstname, lastname, email, phone, password, 
                    identity_document_path, verification_token, email_verified
                ) VALUES (
                    :firstname, :lastname, :email, :phone, :password, 
                    :identity_document_path, :verification_token, 0
                )
            ');
            
            return $stmt->execute([
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $hashedPassword,
                'identity_document_path' => $data['identity_document_path'],
                'verification_token' => $data['verification_token']
            ]);
        } catch (\PDOException $e) {
            error_log('Error creating user: ' . $e->getMessage());
            return false;
        }
    }
    
    public function update($id, $data)
    {
        try {
            $fields = [];
            $params = ['id' => $id];
            
            // Only include fields that are present in the data array
            foreach ($data as $key => $value) {
                if ($key !== 'id') {
                    $fields[] = "$key = :$key";
                    $params[$key] = $value;
                }
            }
            
            if (empty($fields)) {
                return true; // Nothing to update
            }
            
            $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute($params);
        } catch (\PDOException $e) {
            error_log('Error updating user: ' . $e->getMessage());
            return false;
        }
    }
    
    public function updatePassword($id, $password)
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
            return $stmt->execute([
                'id' => $id,
                'password' => $hashedPassword
            ]);
        } catch (\PDOException $e) {
            error_log('Error updating password: ' . $e->getMessage());
            return false;
        }
    }
    
    public function findByVerificationToken($token)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE verification_token = :token");
        $stmt->execute([':token' => $token]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    public function verifyEmail($userId)
    {
        $stmt = $this->db->prepare("
            UPDATE users 
            SET email_verified = 1, verification_token = NULL 
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $userId]);
    }
    
    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if (!$user['email_verified']) {
            return 'not_verified';
        }
        
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }

    // Add method to find user by phone
    public function findByPhone($phone)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE phone = :phone");
        $stmt->execute([':phone' => $phone]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}