<?php
namespace App\Models;

class Newsletter
{
    protected $db;
    
    public function __construct($db)
    {
        $this->db = $db;
    }
    
    public function isSubscribed($email)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM newsletter_subscribers WHERE email = :email");
            $stmt->execute([':email' => $email]);
            return $stmt->fetch() !== false;
        } catch (\PDOException $e) {
            return false;
        }
    }
    
    public function subscribe($email)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO newsletter_subscribers (email, subscribed_at) 
                VALUES (:email, NOW())
            ");
            return $stmt->execute([':email' => $email]);
        } catch (\PDOException $e) {
            error_log('Error subscribing to newsletter: ' . $e->getMessage());
            return false;
        }
    }
}