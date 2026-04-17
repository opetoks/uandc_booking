<?php
require_once '../config/database.php';
require_once '../helpers/AuthHelper.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function register($data) {
        $this->db->query('INSERT INTO users (name, email, phone, address, birth_date, password, verification_token, verification_token_expires, created_at, updated_at) 
                         VALUES (:name, :email, :phone, :address, :birth_date, :password, :verification_token, :verification_token_expires, :created_at, :updated_at)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);
        $this->db->bind(':birth_date', $data['birth_date'] ?? null);
        $this->db->bind(':password', AuthHelper::hashPassword($data['password']));
        $this->db->bind(':verification_token', AuthHelper::generateUUID());
        $this->db->bind(':verification_token_expires', date('Y-m-d H:i:s', strtotime('+24 hours')));
        $this->db->bind(':created_at', date('Y-m-d H:i:s'));
        $this->db->bind(':updated_at', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        
        $user = $this->db->single();
        
        if ($user && AuthHelper::verifyPassword($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return false;
    }
    
    public function findByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        return $this->db->single();
    }
    
    public function findById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        $user = $this->db->single();
        if ($user) {
            unset($user['password']);
        }
        return $user;
    }
    
    public function updateProfile($id, $data) {
        $this->db->query('UPDATE users SET name = :name, phone = :phone, address = :address, birth_date = :birth_date, updated_at = :updated_at WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':phone', $data['phone'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);
        $this->db->bind(':birth_date', $data['birth_date'] ?? null);
        $this->db->bind(':updated_at', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function verifyEmail($token) {
        $this->db->query('UPDATE users SET email_verified_at = :verified_at, verification_token = NULL, verification_token_expires = NULL, updated_at = :updated_at 
                         WHERE verification_token = :token AND verification_token_expires > :current_time');
        
        $this->db->bind(':verified_at', date('Y-m-d H:i:s'));
        $this->db->bind(':updated_at', date('Y-m-d H:i:s'));
        $this->db->bind(':token', $token);
        $this->db->bind(':current_time', date('Y-m-d H:i:s'));
        
        return $this->db->execute() && $this->db->rowCount() > 0;
    }
}
?>