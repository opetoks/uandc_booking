<?php
require_once '../config/database.php';
require_once '../helpers/AuthHelper.php';

class Booking {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function create($data) {
        $this->db->query('INSERT INTO bookings (user_id, trip_id, seat_number, booking_reference, 
                         booking_date, payment_status, payment_method, amount_paid, status, notes, 
                         createdAt, updatedAt) 
                         VALUES (:user_id, :trip_id, :seat_number, :booking_reference, :booking_date, 
                         :payment_status, :payment_method, :amount_paid, :status, :notes, 
                         :createdAt, :updatedAt)');
        
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':trip_id', $data['trip_id']);
        $this->db->bind(':seat_number', $data['seat_number']);
        $this->db->bind(':booking_reference', AuthHelper::generateBookingReference());
        $this->db->bind(':booking_date', date('Y-m-d H:i:s'));
        $this->db->bind(':payment_status', $data['payment_status'] ?? 'pending');
        $this->db->bind(':payment_method', $data['payment_method'] ?? null);
        $this->db->bind(':amount_paid', $data['amount_paid']);
        $this->db->bind(':status', $data['status'] ?? 'confirmed');
        $this->db->bind(':notes', $data['notes'] ?? null);
        $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getUserBookings($user_id) {
        $this->db->query('SELECT b.*, 
                         t.departure_time, t.estimated_arrival, t.fare,
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         bus.plate_number, bus.brand, bus.model,
                         d.name as driver_name
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses bus ON t.bus_id = bus.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         WHERE b.user_id = :user_id
                         ORDER BY b.booking_date DESC');
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }
    
    public function findById($id) {
        $this->db->query('SELECT b.*, 
                         t.departure_time, t.estimated_arrival, t.fare,
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         bus.plate_number, bus.brand, bus.model,
                         d.name as driver_name, d.phone as driver_phone,
                         u.name as user_name, u.email as user_email, u.phone as user_phone
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses bus ON t.bus_id = bus.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         LEFT JOIN users u ON b.user_id = u.id
                         WHERE b.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function findByReference($booking_reference) {
        $this->db->query('SELECT b.*, 
                         t.departure_time, t.estimated_arrival, t.fare,
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         bus.plate_number, bus.brand, bus.model,
                         d.name as driver_name, d.phone as driver_phone,
                         u.name as user_name, u.email as user_email, u.phone as user_phone
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses bus ON t.bus_id = bus.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         LEFT JOIN users u ON b.user_id = u.id
                         WHERE b.booking_reference = :booking_reference');
        $this->db->bind(':booking_reference', $booking_reference);
        return $this->db->single();
    }
    
    public function updatePaymentStatus($id, $payment_status, $payment_method = null) {
        $this->db->query('UPDATE bookings SET payment_status = :payment_status, 
                         payment_method = :payment_method, updatedAt = :updatedAt WHERE id = :id');
        
        $this->db->bind(':id', $id);
        $this->db->bind(':payment_status', $payment_status);
        $this->db->bind(':payment_method', $payment_method);
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function cancelBooking($id) {
        $this->db->query('UPDATE bookings SET status = :status, updatedAt = :updatedAt WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', 'cancelled');
        $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));
        
        return $this->db->execute();
    }
    
    public function getBookedSeats($trip_id) {
        $this->db->query('SELECT seat_number FROM bookings WHERE trip_id = :trip_id AND status = "confirmed"');
        $this->db->bind(':trip_id', $trip_id);
        return $this->db->resultSet();
    }
    
    public function isSeatAvailable($trip_id, $seat_number) {
        $this->db->query('SELECT COUNT(*) as count FROM bookings 
                         WHERE trip_id = :trip_id AND seat_number = :seat_number AND status = "confirmed"');
        $this->db->bind(':trip_id', $trip_id);
        $this->db->bind(':seat_number', $seat_number);
        $result = $this->db->single();
        return $result['count'] == 0;
    }
}
?>