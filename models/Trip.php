<?php
require_once '../config/database.php';

class Trip {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        $this->db->query('INSERT INTO trips (bus_id, driver_id, departure_location_id, arrival_location_id, 
                         departure_time, estimated_arrival, fare, status, createdAt, updatedAt) 
                         VALUES (:bus_id, :driver_id, :departure_location_id, :arrival_location_id, 
                         :departure_time, :estimated_arrival, :fare, :status, :createdAt, :updatedAt)');
        
        $this->db->bind(':bus_id', $data['bus_id']);
        $this->db->bind(':driver_id', $data['driver_id']);
        $this->db->bind(':departure_location_id', $data['departure_location_id']);
        $this->db->bind(':arrival_location_id', $data['arrival_location_id']);
        $this->db->bind(':departure_time', $data['departure_time']);
        $this->db->bind(':estimated_arrival', $data['estimated_arrival']);
        $this->db->bind(':fare', $data['fare']);
        $this->db->bind(':status', $data['status'] ?? 'scheduled');
        $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getAll() {
        $this->db->query('SELECT t.*, 
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         b.plate_number, b.brand, b.model, b.capacity,
                         d.name as driver_name, d.phone as driver_phone
                         FROM trips t
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses b ON t.bus_id = b.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         ORDER BY t.departure_time DESC');
        return $this->db->resultSet();
    }
    
    public function searchTrips($departure_location_id, $arrival_location_id, $departure_date = null) {
        $query = 'SELECT t.*, 
                  dl.name as departure_location, dl.code as departure_code,
                  al.name as arrival_location, al.code as arrival_code,
                  b.plate_number, b.brand, b.model, b.capacity,
                  d.name as driver_name, d.phone as driver_phone,
                  (b.capacity - COALESCE(booked_seats.count, 0)) as available_seats
                  FROM trips t
                  LEFT JOIN locations dl ON t.departure_location_id = dl.id
                  LEFT JOIN locations al ON t.arrival_location_id = al.id
                  LEFT JOIN buses b ON t.bus_id = b.id
                  LEFT JOIN drivers d ON t.driver_id = d.id
                  LEFT JOIN (
                      SELECT trip_id, COUNT(*) as count 
                      FROM bookings 
                      WHERE status = "confirmed" 
                      GROUP BY trip_id
                  ) booked_seats ON t.id = booked_seats.trip_id
                  WHERE t.departure_location_id = :departure_location_id 
                  AND t.arrival_location_id = :arrival_location_id 
                  AND t.status = "scheduled"';
        
        if ($departure_date) {
            $query .= ' AND DATE(t.departure_time) = :departure_date';
        }
        
        $query .= ' ORDER BY t.departure_time ASC';
        
        $this->db->query($query);
        $this->db->bind(':departure_location_id', $departure_location_id);
        $this->db->bind(':arrival_location_id', $arrival_location_id);
        
        if ($departure_date) {
            $this->db->bind(':departure_date', $departure_date);
        }
        
        return $this->db->resultSet();
    }
    
    public function findById($id) {
        $this->db->query('SELECT t.*, 
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         b.plate_number, b.brand, b.model, b.capacity,
                         d.name as driver_name, d.phone as driver_phone
                         FROM trips t
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses b ON t.bus_id = b.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         WHERE t.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function update($id, $data) {
        $this->db->query('UPDATE trips SET bus_id = :bus_id, driver_id = :driver_id, 
                         departure_location_id = :departure_location_id, arrival_location_id = :arrival_location_id,
                         departure_time = :departure_time, estimated_arrival = :estimated_arrival, 
                         fare = :fare, status = :status, updatedAt = :updatedAt WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':bus_id', $data['bus_id']);
        $this->db->bind(':driver_id', $data['driver_id']);
        $this->db->bind(':departure_location_id', $data['departure_location_id']);
        $this->db->bind(':arrival_location_id', $data['arrival_location_id']);
        $this->db->bind(':departure_time', $data['departure_time']);
        $this->db->bind(':estimated_arrival', $data['estimated_arrival']);
        $this->db->bind(':fare', $data['fare']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function delete($id) {
        $this->db->query('DELETE FROM trips WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    public function getAvailableSeats($trip_id) {
        $this->db->query('SELECT b.capacity - COALESCE(booked_seats.count, 0) as available_seats
                         FROM trips t
                         LEFT JOIN buses b ON t.bus_id = b.id
                         LEFT JOIN (
                             SELECT trip_id, COUNT(*) as count 
                             FROM bookings 
                             WHERE trip_id = :trip_id AND status = "confirmed"
                         ) booked_seats ON t.id = booked_seats.trip_id
                         WHERE t.id = :trip_id');
        $this->db->bind(':trip_id', $trip_id);
        $result = $this->db->single();
        return $result ? $result['available_seats'] : 0;
    }
}
?>