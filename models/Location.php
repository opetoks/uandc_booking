<?php
require_once '../config/database.php';

class Location {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        $this->db->query('INSERT INTO locations (name, code, timezone, createdAt, updatedAt) 
                         VALUES (:name, :code, :timezone, :createdAt, :updatedAt)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':timezone', $data['timezone'] ?? 'UTC');
        $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getAll() {
        $this->db->query('SELECT * FROM locations ORDER BY name ASC');
        return $this->db->resultSet();
    }
    
    public function findById($id) {
        $this->db->query('SELECT * FROM locations WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function findByCode($code) {
        $this->db->query('SELECT * FROM locations WHERE code = :code');
        $this->db->bind(':code', $code);
        return $this->db->single();
    }
    
    public function update($id, $data) {
        $this->db->query('UPDATE locations SET name = :name, code = :code, timezone = :timezone, updatedAt = :updatedAt WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':timezone', $data['timezone'] ?? 'UTC');
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function delete($id) {
        $this->db->query('DELETE FROM locations WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>