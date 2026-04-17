<?php
require_once '../config/database.php';

class Driver {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        $this->db->query('INSERT INTO drivers (name, license_number, phone, is_active, createdAt, updatedAt) 
                         VALUES (:name, :license_number, :phone, :is_active, :createdAt, :updatedAt)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':license_number', $data['license_number']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':is_active', $data['is_active'] ?? 1);
        $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getAll() {
        $this->db->query('SELECT * FROM drivers ORDER BY name ASC');
        return $this->db->resultSet();
    }
    
    public function getActive() {
        $this->db->query('SELECT * FROM drivers WHERE is_active = 1 ORDER BY name ASC');
        return $this->db->resultSet();
    }
    
    public function findById($id) {
        $this->db->query('SELECT * FROM drivers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function update($id, $data) {
        $this->db->query('UPDATE drivers SET name = :name, license_number = :license_number, 
                         phone = :phone, is_active = :is_active, updatedAt = :updatedAt WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':license_number', $data['license_number']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':is_active', $data['is_active']);
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function delete($id) {
        $this->db->query('DELETE FROM drivers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>