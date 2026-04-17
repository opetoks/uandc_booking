<?php
require_once '../config/database.php';

class Bus {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        $this->db->query('INSERT INTO buses (plate_number, brand, model, capacity, status, createdAt, updatedAt) 
                         VALUES (:plate_number, :brand, :model, :capacity, :status, :createdAt, :updatedAt)');
        
        $this->db->bind(':plate_number', $data['plate_number']);
        $this->db->bind(':brand', $data['brand']);
        $this->db->bind(':model', $data['model']);
        $this->db->bind(':capacity', $data['capacity']);
        $this->db->bind(':status', $data['status'] ?? 'active');
        $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getAll() {
        $this->db->query('SELECT * FROM buses ORDER BY plate_number ASC');
        return $this->db->resultSet();
    }
    
    public function getActive() {
        $this->db->query('SELECT * FROM buses WHERE status = :status ORDER BY plate_number ASC');
        $this->db->bind(':status', 'active');
        return $this->db->resultSet();
    }
    
    public function findById($id) {
        $this->db->query('SELECT * FROM buses WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function update($id, $data) {
        $this->db->query('UPDATE buses SET plate_number = :plate_number, brand = :brand, model = :model, 
                         capacity = :capacity, status = :status, updatedAt = :updatedAt WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':plate_number', $data['plate_number']);
        $this->db->bind(':brand', $data['brand']);
        $this->db->bind(':model', $data['model']);
        $this->db->bind(':capacity', $data['capacity']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function delete($id) {
        $this->db->query('DELETE FROM buses WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>