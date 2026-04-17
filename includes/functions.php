<?php
function formatCurrency($amount) {
    return html_entity_decode('&#8358;', ENT_QUOTES, 'UTF-8') . number_format((float) $amount, 2);
}

function formatDate($date) {
    return date('M j, Y g:i A', strtotime($date));
}

function formatDateTime($datetime) {
    return date('D, M j, Y - g:ia', strtotime($datetime));
}

function generateBookingReference() {
    return 'UCW' . strtoupper(substr(uniqid(), -8));
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function showAlert($message, $type = 'info') {
    $alertClass = [
        'success' => 'bg-green-100 border-green-500 text-green-700',
        'error' => 'bg-red-100 border-red-500 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
        'info' => 'bg-blue-100 border-blue-500 text-blue-700'
    ];
    
    $class = isset($alertClass[$type]) ? $alertClass[$type] : $alertClass['info'];
    
    return "<div class='border-l-4 p-4 mb-4 {$class}' role='alert'>
                <p class='font-medium'>{$message}</p>
            </div>";
}

class BookingSystem {
    private $db;
    private $lastBookingError = '';
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getLocations() {
        $this->db->query('SELECT * FROM locations ORDER BY name ASC');
        return $this->db->resultSet();
    }
    
    public function searchTrips($departure_id, $arrival_id, $date = null) {
        $query = 'SELECT t.*, 
                  dl.name as departure_location, dl.code as departure_code,
                  al.name as arrival_location, al.code as arrival_code,
                  b.plate_number, b.brand, b.model, b.capacity,
                  d.name as driver_name,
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
                  WHERE t.departure_location_id = :departure_id 
                  AND t.arrival_location_id = :arrival_id 
                  AND t.status = "scheduled"';
        
        if ($date) {
            $query .= ' AND DATE(t.departure_time) = :date';
        }
        
        $query .= ' ORDER BY t.departure_time ASC';
        
        $this->db->query($query);
        $this->db->bind(':departure_id', $departure_id);
        $this->db->bind(':arrival_id', $arrival_id);
        
        if ($date) {
            $this->db->bind(':date', $date);
        }
        
        return $this->db->resultSet();
    }
    
    public function getTripById($id) {
        $this->db->query('SELECT t.*, 
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         b.plate_number, b.brand, b.model, b.capacity, b.image_path,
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
    
    public function getOngoingTrips() {
        $db = new Database();
        $db->query("
            SELECT trips.*, buses.image_path, buses.brand, buses.model, buses.plate_number,
                   d.name AS driver_name,
                   dl.name AS departure_location,
                   al.name AS arrival_location
            FROM trips
            JOIN buses ON trips.bus_id = buses.id
            JOIN drivers d ON trips.driver_id = d.id
            JOIN locations dl ON trips.departure_location_id = dl.id
            JOIN locations al ON trips.arrival_location_id = al.id
            WHERE trips.status = 'ongoing'
            ORDER BY departure_time ASC
        ");
        return $db->resultSet();
    }


   public function updateTrip($id, $data) {
        $this->db->query("UPDATE trips SET 
            fare = :fare,
            departure_time = :departure_time,
            estimated_arrival = :estimated_arrival,
            status = :status,
            image_path = :image_path,
            departure_location_id = :departure_location_id,
            arrival_location_id = :arrival_location_id,
            driver_id = :driver_id
            WHERE id = :id");

        $this->db->bind(':fare', $data['fare']);
        $this->db->bind(':departure_time', $data['departure_time']);
        $this->db->bind(':estimated_arrival', $data['estimated_arrival']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':image_path', $data['image_path']);
        $this->db->bind(':departure_location_id', $data['departure_location_id']);
        $this->db->bind(':arrival_location_id', $data['arrival_location_id']);
        $this->db->bind(':driver_id', $data['driver_id']);
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }


    public function deleteTrip($id) {
        $this->db->query("DELETE FROM trips WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    
    public function getBookedSeats($trip_id) {
        $this->db->query('SELECT seat_number FROM bookings WHERE trip_id = :trip_id AND status = "confirmed"');
        $this->db->bind(':trip_id', $trip_id);
        return $this->db->resultSet();
    }

    public function getLastBookingError() {
        return $this->lastBookingError;
    }

    private function setBookingError($message) {
        $this->lastBookingError = $message;
        return false;
    }

    private function isSupportedPaymentMethod($paymentMethod) {
        return in_array($paymentMethod, ['cash', 'bank_transfer'], true);
    }

    private function isValidSeatNumber($seatNumber, $capacity) {
        if (!preg_match('/^A(\d+)$/', $seatNumber, $matches)) {
            return false;
        }

        $seatIndex = (int) $matches[1];
        return $seatIndex >= 1 && $seatIndex <= (int) $capacity;
    }

    private function generateUniqueBookingReference() {
        do {
            $reference = generateBookingReference();
            $this->db->query('SELECT id FROM bookings WHERE booking_reference = :reference LIMIT 1');
            $this->db->bind(':reference', $reference);
            $existing = $this->db->single();
        } while ($existing);

        return $reference;
    }
    
    public function createBooking($data) {
        $this->lastBookingError = '';

        if (
            empty($data['user_id']) ||
            empty($data['trip_id']) ||
            empty($data['seat_number']) ||
            empty($data['payment_method'])
        ) {
            return $this->setBookingError('Incomplete booking details. Please review your trip and try again.');
        }

        if (!$this->isSupportedPaymentMethod($data['payment_method'])) {
            return $this->setBookingError('The selected payment method is not available yet.');
        }

        $transactionStarted = false;

        try {
            $this->db->beginTransaction();
            $transactionStarted = true;

            $this->db->query('SELECT t.id, t.status, t.departure_time, b.capacity
                              FROM trips t
                              LEFT JOIN buses b ON t.bus_id = b.id
                              WHERE t.id = :trip_id
                              FOR UPDATE');
            $this->db->bind(':trip_id', (int) $data['trip_id']);
            $trip = $this->db->single();

            if (!$trip) {
                $this->db->cancelTransaction();
                return $this->setBookingError('This trip is no longer available.');
            }

            if ($trip['status'] !== 'scheduled') {
                $this->db->cancelTransaction();
                return $this->setBookingError('Only scheduled trips can be booked.');
            }

            if (strtotime($trip['departure_time']) <= time()) {
                $this->db->cancelTransaction();
                return $this->setBookingError('This trip has already departed or is closed for booking.');
            }

            if (!$this->isValidSeatNumber($data['seat_number'], $trip['capacity'])) {
                $this->db->cancelTransaction();
                return $this->setBookingError('The selected seat is invalid for this vehicle.');
            }

            $this->db->query('SELECT seat_number
                              FROM bookings
                              WHERE trip_id = :trip_id AND status = "confirmed"
                              FOR UPDATE');
            $this->db->bind(':trip_id', (int) $data['trip_id']);
            $confirmedSeats = $this->db->resultSet();
            $bookedSeatNumbers = array_column($confirmedSeats, 'seat_number');

            if (count($bookedSeatNumbers) >= (int) $trip['capacity']) {
                $this->db->cancelTransaction();
                return $this->setBookingError('This trip is fully booked.');
            }

            if (in_array($data['seat_number'], $bookedSeatNumbers, true)) {
                $this->db->cancelTransaction();
                return $this->setBookingError('That seat has just been taken. Please choose another seat.');
            }

            $this->db->query('INSERT INTO bookings (user_id, trip_id, seat_number, booking_reference, 
                             booking_date, payment_status, payment_method, amount_paid, status, 
                             createdAt, updatedAt) 
                             VALUES (:user_id, :trip_id, :seat_number, :booking_reference, :booking_date, 
                             :payment_status, :payment_method, :amount_paid, :status, 
                             :createdAt, :updatedAt)');
            
            $this->db->bind(':user_id', (int) $data['user_id']);
            $this->db->bind(':trip_id', (int) $data['trip_id']);
            $this->db->bind(':seat_number', $data['seat_number']);
            $this->db->bind(':booking_reference', $this->generateUniqueBookingReference());
            $this->db->bind(':booking_date', date('Y-m-d H:i:s'));
            $this->db->bind(':payment_status', isset($data['payment_status']) ? $data['payment_status'] : 'pending');
            $this->db->bind(':payment_method', $data['payment_method']);
            $this->db->bind(':amount_paid', $data['amount_paid']);
            $this->db->bind(':status', 'confirmed');
            $this->db->bind(':createdAt', date('Y-m-d H:i:s'));
            $this->db->bind(':updatedAt', date('Y-m-d H:i:s'));

            if (!$this->db->execute()) {
                $this->db->cancelTransaction();
                return $this->setBookingError('Booking failed while saving your reservation. Please try again.');
            }

            $bookingId = $this->db->lastInsertId();
            $this->db->endTransaction();
            return $bookingId;
        } catch (Throwable $e) {
            if ($transactionStarted) {
                $this->db->cancelTransaction();
            }

            error_log('Booking creation failed: ' . $e->getMessage());
            return $this->setBookingError('We could not complete the booking right now. Please try again.');
        }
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
    
    public function getTotalBookings() {
        $this->db->query('SELECT COUNT(*) as total FROM bookings');
        $result = $this->db->single();
        return $result['total'];
    }
    
    public function getTotalRevenue() {
        $this->db->query('SELECT SUM(amount_paid) as total FROM bookings WHERE payment_status = "paid"');
        $result = $this->db->single();
        return isset($result['total']) ? $result['total'] : 0;
    }
    
    public function getActiveTrips() {
        $this->db->query('SELECT COUNT(*) as total FROM trips WHERE status = "scheduled" AND departure_time > NOW()');
        $result = $this->db->single();
        return $result['total'];
    }
    
    public function getTotalUsers() {
        $this->db->query('SELECT COUNT(*) as total FROM users WHERE is_admin = 0');
        $result = $this->db->single();
        return $result['total'];
    }
    
    public function addUser($name, $email, $phone, $role, $password) {
        $this->db->query("INSERT INTO users (name, email, phone, role, password, created_at, updated_at) 
                        VALUES (:name, :email, :phone, :role, :password, NOW(), NOW())");
        $this->db->bind(':name', $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':role', $role);
        $this->db->bind(':password', $password);
        return $this->db->execute();
    }
    
    public function getRecentBookings($limit = 10) {
        $this->db->query('SELECT b.*, 
                         t.departure_time, t.estimated_arrival, t.fare,
                         dl.name as departure_location, dl.code as departure_code,
                         al.name as arrival_location, al.code as arrival_code,
                         bus.plate_number, bus.brand, bus.model,
                         d.name as driver_name,
                         u.name as user_name, u.email as user_email
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN buses bus ON t.bus_id = bus.id
                         LEFT JOIN drivers d ON t.driver_id = d.id
                         LEFT JOIN users u ON b.user_id = u.id
                         ORDER BY b.booking_date DESC
                         LIMIT :limit');
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }
    
    public function getAllBookingsAdmin($status_filter = '', $payment_filter = '', $search = '') {
        $query = 'SELECT b.*, 
                  t.departure_time, t.estimated_arrival, t.fare,
                  dl.name as departure_location, dl.code as departure_code,
                  al.name as arrival_location, al.code as arrival_code,
                  bus.plate_number, bus.brand, bus.model,
                  d.name as driver_name,
                  u.name as user_name, u.email as user_email
                  FROM bookings b
                  LEFT JOIN trips t ON b.trip_id = t.id
                  LEFT JOIN locations dl ON t.departure_location_id = dl.id
                  LEFT JOIN locations al ON t.arrival_location_id = al.id
                  LEFT JOIN buses bus ON t.bus_id = bus.id
                  LEFT JOIN drivers d ON t.driver_id = d.id
                  LEFT JOIN users u ON b.user_id = u.id
                  WHERE 1=1';
        
        if ($status_filter) {
            $query .= ' AND b.status = :status';
        }
        
        if ($payment_filter) {
            $query .= ' AND b.payment_status = :payment';
        }
        
        if ($search) {
            $query .= ' AND (b.booking_reference LIKE :search OR u.name LIKE :search OR u.email LIKE :search)';
        }
        
        $query .= ' ORDER BY b.booking_date DESC';
        
        $this->db->query($query);
        
        if ($status_filter) {
            $this->db->bind(':status', $status_filter);
        }
        
        if ($payment_filter) {
            $this->db->bind(':payment', $payment_filter);
        }
        
        if ($search) {
            $this->db->bind(':search', '%' . $search . '%');
        }
        
        return $this->db->resultSet();
    }
    
    public function getBookingById($id) {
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
    
    public function updatePaymentStatus($booking_id, $status) {
        $this->db->query('UPDATE bookings SET payment_status = :status, updatedAt = :updated WHERE id = :id');
        $this->db->bind(':id', $booking_id);
        $this->db->bind(':status', $status);
        $this->db->bind(':updated', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }
    
    public function cancelBooking($booking_id) {
        $this->db->query('UPDATE bookings SET status = "cancelled", updatedAt = :updated WHERE id = :id');
        $this->db->bind(':id', $booking_id);
        $this->db->bind(':updated', date('Y-m-d H:i:s'));
        return $this->db->execute();
    }

    /**
     * Additional methods for BookingSystem class to support trip creation
     * Add these methods to your existing BookingSystem class
     */

    // Add these methods to your BookingSystem class in includes/functions.php


    public function getAllBuses() {
        try {
            $this->db->query("
                SELECT b.*, 
                    CONCAT(b.brand, ' ', b.model) as full_name,
                    b.capacity,
                    b.plate_number,
                    b.status
                FROM buses b 
                WHERE b.status = 'active'
                ORDER BY b.brand, b.model
            ");
            
            return $this->db->resultSet();
        } catch (Exception $e) {
            error_log("Error fetching buses: " . $e->getMessage());
            return [];
        }
    }

    // public function getAllDrivers() {
    //     try {
    //         $this->db->query("
    //             SELECT d.*, 
    //                 d.name,
    //                 d.license_number,
    //                 d.phone,
    //                 d.status
    //             FROM drivers d 
    //             WHERE d.status = 'active'
    //             ORDER BY d.name
    //         ");
            
    //         return $this->db->resultSet();
    //     } catch (Exception $e) {
    //         error_log("Error fetching drivers: " . $e->getMessage());
    //         return [];
    //     }
    // }

    public function getAllDrivers() {
        $this->db->query("SELECT id, name, license_number FROM drivers WHERE is_active = 1");
        return $this->db->resultSet();
    }

    public function createTrip($trip_data) {
        try {
            $this->db->query("
                INSERT INTO trips (
                    bus_id, 
                    driver_id, 
                    departure_location_id, 
                    arrival_location_id, 
                    departure_time, 
                    estimated_arrival, 
                    fare, 
                    status, 
                    createdAt, 
                    updatedAt
                ) VALUES (
                    :bus_id, 
                    :driver_id, 
                    :departure_location_id, 
                    :arrival_location_id, 
                    :departure_time, 
                    :estimated_arrival, 
                    :fare, 
                    :status, 
                    NOW(), 
                    NOW()
                )
            ");
            
            $this->db->bind(':bus_id', $trip_data['bus_id']);
            $this->db->bind(':driver_id', $trip_data['driver_id']);
            $this->db->bind(':departure_location_id', $trip_data['departure_location_id']);
            $this->db->bind(':arrival_location_id', $trip_data['arrival_location_id']);
            $this->db->bind(':departure_time', $trip_data['departure_time']);
            $this->db->bind(':estimated_arrival', $trip_data['estimated_arrival']);
            $this->db->bind(':fare', $trip_data['fare']);
            $this->db->bind(':status', $trip_data['status']);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error creating trip: " . $e->getMessage());
            return false;
        }
    }

    public function isBusAvailable($bus_id, $departure_time, $estimated_arrival) {
        try {
            $this->db->query("
                SELECT COUNT(*) as conflict_count
                FROM trips 
                WHERE bus_id = :bus_id 
                AND status IN ('scheduled', 'ongoing')
                AND (
                    (departure_time <= :departure_time AND estimated_arrival > :departure_time) OR
                    (departure_time < :estimated_arrival AND estimated_arrival >= :estimated_arrival) OR
                    (departure_time >= :departure_time AND estimated_arrival <= :estimated_arrival)
                )
            ");
            
            $this->db->bind(':bus_id', $bus_id);
            $this->db->bind(':departure_time', $departure_time);
            $this->db->bind(':estimated_arrival', $estimated_arrival);
            
            $result = $this->db->single();
            return $result['conflict_count'] == 0;
        } catch (Exception $e) {
            error_log("Error checking bus availability: " . $e->getMessage());
            return false;
        }
    }

    public function isDriverAvailable($driver_id, $departure_time, $estimated_arrival) {
        try {
            $this->db->query("
                SELECT COUNT(*) as conflict_count
                FROM trips 
                WHERE driver_id = :driver_id 
                AND status IN ('scheduled', 'ongoing')
                AND (
                    (departure_time <= :departure_time AND estimated_arrival > :departure_time) OR
                    (departure_time < :estimated_arrival AND estimated_arrival >= :estimated_arrival) OR
                    (departure_time >= :departure_time AND estimated_arrival <= :estimated_arrival)
                )
            ");
            
            $this->db->bind(':driver_id', $driver_id);
            $this->db->bind(':departure_time', $departure_time);
            $this->db->bind(':estimated_arrival', $estimated_arrival);
            
            $result = $this->db->single();
            return $result['conflict_count'] == 0;
        } catch (Exception $e) {
            error_log("Error checking driver availability: " . $e->getMessage());
            return false;
        }
    }

    public function getAllTripsAdmin($status_filter = '', $search = '') {
        try {
            $query = "
                SELECT t.*, 
                    dl.name as departure_location,
                    al.name as arrival_location,
                    CONCAT(b.brand, ' ', b.model) as bus_info,
                    b.plate_number,
                    d.name as driver_name
                FROM trips t
                LEFT JOIN locations dl ON t.departure_location_id = dl.id
                LEFT JOIN locations al ON t.arrival_location_id = al.id
                LEFT JOIN buses b ON t.bus_id = b.id
                LEFT JOIN drivers d ON t.driver_id = d.id
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($status_filter)) {
                $query .= " AND t.status = :status";
                $params[':status'] = $status_filter;
            }
            
            if (!empty($search)) {
                $query .= " AND (
                    dl.name LIKE :search OR 
                    al.name LIKE :search OR 
                    d.name LIKE :search OR 
                    b.plate_number LIKE :search OR
                    CONCAT(b.brand, ' ', b.model) LIKE :search
                )";
                $params[':search'] = '%' . $search . '%';
            }
            
            $query .= " ORDER BY t.departure_time DESC";
            
            $this->db->query($query);
            
            foreach ($params as $param => $value) {
                $this->db->bind($param, $value);
            }
            
            return $this->db->resultSet();
        } catch (Exception $e) {
            error_log("Error fetching trips: " . $e->getMessage());
            return [];
        }
    }

    public function updateTripStatus($trip_id, $status) {
        try {
            $this->db->query("
                UPDATE trips 
                SET status = :status, updatedAt = NOW() 
                WHERE id = :trip_id
            ");
            
            $this->db->bind(':status', $status);
            $this->db->bind(':trip_id', $trip_id);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error updating trip status: " . $e->getMessage());
            return false;
        }
    }

    // public function getTripById($trip_id) {
    //     try {
    //         $this->db->query("
    //             SELECT t.*, 
    //                    dl.name as departure_location,
    //                    al.name as arrival_location,
    //                    CONCAT(b.brand, ' ', b.model) as bus_info,
    //                    b.plate_number,
    //                    b.capacity,
    //                    d.name as driver_name,
    //                    d.phone as driver_phone,
    //                    d.license_number
    //             FROM trips t
    //             LEFT JOIN locations dl ON t.departure_location_id = dl.id
    //             LEFT JOIN locations al ON t.arrival_location_id = al.id
    //             LEFT JOIN buses b ON t.bus_id = b.id
    //             LEFT JOIN drivers d ON t.driver_id = d.id
    //             WHERE t.id = :trip_id
    //         ");
            
    //         $this->db->bind(':trip_id', $trip_id);
            
    //         return $this->db->single();
    //     } catch (Exception $e) {
    //         error_log("Error fetching trip: " . $e->getMessage());
    //         return null;
    //     }
    // }

    public function getAvailableSeats($trip_id) {
        try {
            // Get bus capacity
            $this->db->query("
                SELECT b.capacity 
                FROM trips t 
                JOIN buses b ON t.bus_id = b.id 
                WHERE t.id = :trip_id
            ");
            
            $this->db->bind(':trip_id', $trip_id);
            $bus = $this->db->single();
            
            if (!$bus) {
                return 0;
            }
            
            // Get booked seats count
            $this->db->query("
                SELECT COUNT(*) as booked_seats 
                FROM bookings 
                WHERE trip_id = :trip_id 
                AND status IN ('confirmed', 'completed')
            ");
            
            $this->db->bind(':trip_id', $trip_id);
            $booking = $this->db->single();
            
            $booked_seats = $booking ? $booking['booked_seats'] : 0;
            
            return $bus['capacity'] - $booked_seats;
        } catch (Exception $e) {
            error_log("Error calculating available seats: " . $e->getMessage());
            return 0;
        }
    }
    
    // Fleet Management Methods
    public function getAllBusesAdmin($status_filter = '', $search = '') {
        try {
            $query = "
                SELECT b.*, 
                       CONCAT(b.brand, ' ', b.model) as full_name
                FROM buses b 
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($status_filter)) {
                $query .= " AND b.status = :status";
                $params[':status'] = $status_filter;
            }
            
            if (!empty($search)) {
                $query .= " AND (
                    b.plate_number LIKE :search OR 
                    b.brand LIKE :search OR 
                    b.model LIKE :search
                )";
                $params[':search'] = '%' . $search . '%';
            }
            
            $query .= " ORDER BY b.createdAt DESC";
            
            $this->db->query($query);
            
            foreach ($params as $param => $value) {
                $this->db->bind($param, $value);
            }
            
            return $this->db->resultSet();
        } catch (Exception $e) {
            error_log("Error fetching buses: " . $e->getMessage());
            return [];
        }
   }

    public function addBus($plate_number, $brand, $model, $capacity, $status, $image_path = null) {
        try {
            $this->db->query("
                INSERT INTO buses (
                    plate_number, 
                    brand, 
                    model, 
                    capacity, 
                    status, 
                    image_path,
                    createdAt, 
                    updatedAt
                ) VALUES (
                    :plate_number, 
                    :brand, 
                    :model, 
                    :capacity, 
                    :status, 
                    :image_path,
                    NOW(), 
                    NOW()
                )
            ");
            
            $this->db->bind(':plate_number', $plate_number);
           $this->db->bind(':brand', $brand);
            $this->db->bind(':model', $model);
            $this->db->bind(':capacity', $capacity);
            $this->db->bind(':status', $status);
            $this->db->bind(':image_path', $image_path);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error adding bus: " . $e->getMessage());
            return false;
        }
    }

    public function updateBus($id, $plate, $brand, $model, $capacity, $status, $image_path = null) {
        $db = new Database();
        $query = "UPDATE buses SET plate_number = :plate, brand = :brand, model = :model, capacity = :capacity, status = :status";

        if ($image_path !== null) {
            $query .= ", image_path = :image_path";
        }

        $query .= ", updatedAt = NOW() WHERE id = :id";

        $db->query($query);
        $db->bind(':plate', $plate);
        $db->bind(':brand', $brand);
        $db->bind(':model', $model);
        $db->bind(':capacity', $capacity);
        $db->bind(':status', $status);
        $db->bind(':id', $id);

        if ($image_path !== null) {
            $db->bind(':image_path', $image_path);
        }

        return $db->execute();
    }

    public function updateBusStatus($bus_id, $status) {
        try {
            $this->db->query("
                UPDATE buses 
                SET status = :status, updatedAt = NOW() 
                WHERE id = :bus_id
            ");
            
            $this->db->bind(':status', $status);
            $this->db->bind(':bus_id', $bus_id);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error updating bus status: " . $e->getMessage());
            return false;
        }
    }

    // Driver Management Methods
    public function getAllDriversAdmin($status_filter = '', $search = '') {
        try {
            $query = "
                SELECT d.*
                FROM drivers d 
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($status_filter)) {
                $query .= " AND d.is_active = :status";
                $params[':status'] = $status_filter;
            }
           
            if (!empty($search)) {
                $query .= " AND (
                    d.name LIKE :search OR 
                    d.license_number LIKE :search OR 
                    d.phone LIKE :search OR
                   d.email LIKE :search
                )";
                $params[':search'] = '%' . $search . '%';
            }
            
            $query .= " ORDER BY d.createdAt DESC";
            
            $this->db->query($query);
            
            foreach ($params as $param => $value) {
                $this->db->bind($param, $value);
            }
            
            return $this->db->resultSet();
        } catch (Exception $e) {
            error_log("Error fetching drivers: " . $e->getMessage());
            return [];
        }
    }

    public function addDriver($name, $license_number, $phone, $email = null, $address = null, $hire_date = null, $status = 'active') {
        try {
            $this->db->query("
                INSERT INTO drivers (
                    name, 
                    license_number, 
                    phone, 
                    email, 
                    address, 
                    hire_date, 
                    status,
                    createdAt, 
                    updatedAt
                ) VALUES (
                    :name, 
                    :license_number, 
                    :phone, 
                    :email, 
                    :address, 
                    :hire_date, 
                    :status,
                    NOW(), 
                    NOW()
                )
            ");
            
            $this->db->bind(':name', $name);
            $this->db->bind(':license_number', $license_number);
            $this->db->bind(':phone', $phone);
            $this->db->bind(':email', $email);
            $this->db->bind(':address', $address);
            $this->db->bind(':hire_date', $hire_date);
            $this->db->bind(':status', $status);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error adding driver: " . $e->getMessage());
            return false;
        }
    }

    public function updateDriver($id, $name, $license_number, $phone, $email, $address, $hire_date, $status) {
        $db = new Database();
        $db->query("UPDATE drivers 
                    SET name = :name, license_number = :license, phone = :phone, email = :email, 
                        address = :address, hire_date = :hire_date, is_active = :status, updatedAt = NOW()
                    WHERE id = :id");
        $db->bind(':name', $name);
        $db->bind(':license', $license_number);
        $db->bind(':phone', $phone);
        $db->bind(':email', $email);
        $db->bind(':address', $address);
        $db->bind(':hire_date', $hire_date);
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        return $db->execute();
    }

    public function getDriverById($id) {
        $db = new Database();
        $db->query("SELECT * FROM drivers WHERE id = :id AND deletedAt IS NULL");
        $db->bind(':id', $id);
        return $db->single();
    }


    public function updateDriverStatus($driver_id, $status) {
        try {
            $this->db->query("
               UPDATE drivers 
                SET is_active = :status, updatedAt = NOW() 
                WHERE id = :driver_id
            ");
            
            $this->db->bind(':status', $status);
            $this->db->bind(':driver_id', $driver_id);
            
            return $this->db->execute();
        } catch (Exception $e) {
            error_log("Error updating driver status: " . $e->getMessage());
            return false;
        }
    }

    public function getTripsByDriverId($driver_id) {
        $db = new Database();
        $db->query("
            SELECT 
                t.*, 
                b.plate_number, b.brand, b.model, 
                dl.name AS departure_location, 
                al.name AS arrival_location
            FROM trips t
            JOIN buses b ON t.bus_id = b.id
            JOIN locations dl ON t.departure_location_id = dl.id
            JOIN locations al ON t.arrival_location_id = al.id
            WHERE t.driver_id = :driver_id
            ORDER BY t.departure_time DESC
        ");
        $db->bind(':driver_id', $driver_id);
        return $db->resultSet();
    }


    // Reports and Analytics Methods
    public function getComprehensiveReports($start_date, $end_date) {
        try {
            $reports = [];
            
            // Total Revenue
            $this->db->query("
                SELECT COALESCE(SUM(amount_paid), 0) as total_revenue
                FROM bookings 
                WHERE payment_status = 'paid' 
                AND booking_date BETWEEN :start_date AND :end_date
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $result = $this->db->single();
            $reports['total_revenue'] = $result['total_revenue'];
            
            // Total Bookings
            $this->db->query("
                SELECT COUNT(*) as total_bookings
                FROM bookings 
                WHERE booking_date BETWEEN :start_date AND :end_date
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $result = $this->db->single();
            $reports['total_bookings'] = $result['total_bookings'];
            
            // Active Trips
            $this->db->query("
                SELECT COUNT(*) as active_trips
                FROM trips 
                WHERE status = 'scheduled' 
                AND departure_time > NOW()
            ");
            $result = $this->db->single();
            $reports['active_trips'] = $result['active_trips'];
            
            // Total Customers
            $this->db->query("
                SELECT COUNT(DISTINCT user_id) as total_customers
                FROM bookings 
                WHERE booking_date BETWEEN :start_date AND :end_date
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $result = $this->db->single();
            $reports['total_customers'] = $result['total_customers'];
            
            // Revenue Trend (last 30 days)
            $this->db->query("
                SELECT DATE(booking_date) as date, 
                       SUM(amount_paid) as revenue
                FROM bookings 
                WHERE payment_status = 'paid' 
                AND booking_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(booking_date)
                ORDER BY date ASC
            ");
            $reports['revenue_trend'] = $this->db->resultSet();
            
            // Booking Status Distribution
            $this->db->query("
                SELECT status, COUNT(*) as count
                FROM bookings 
                WHERE booking_date BETWEEN :start_date AND :end_date
                GROUP BY status
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $status_results = $this->db->resultSet();
            
            $reports['booking_status'] = [
                'confirmed' => 0,
                'cancelled' => 0,
                'completed' => 0
            ];
            
            foreach ($status_results as $status) {
                $reports['booking_status'][$status['status']] = $status['count'];
            }
            
            // Popular Routes
            $this->db->query("
                SELECT CONCAT(dl.name, ' -> ', al.name) as route,
                       COUNT(b.id) as bookings,
                       SUM(b.amount_paid) as revenue
                FROM bookings b
                JOIN trips t ON b.trip_id = t.id
                JOIN locations dl ON t.departure_location_id = dl.id
                JOIN locations al ON t.arrival_location_id = al.id
                WHERE b.booking_date BETWEEN :start_date AND :end_date
                GROUP BY t.departure_location_id, t.arrival_location_id
                ORDER BY bookings DESC
                LIMIT 5
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $reports['popular_routes'] = $this->db->resultSet();
            
            // Fleet Performance
            $this->db->query("
                SELECT CONCAT(bus.brand, ' ', bus.model) as bus_info,
                       bus.plate_number,
                       COUNT(t.id) as trips,
                       COALESCE(SUM(b.amount_paid), 0) as revenue
                FROM buses bus
                LEFT JOIN trips t ON bus.id = t.bus_id
                LEFT JOIN bookings b ON t.id = b.trip_id AND b.payment_status = 'paid'
                WHERE t.departure_time BETWEEN :start_date AND :end_date
                GROUP BY bus.id
                ORDER BY revenue DESC
                LIMIT 5
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $reports['fleet_performance'] = $this->db->resultSet();
            
            // Recent Transactions
            $this->db->query("
                SELECT b.booking_reference,
                       b.booking_date,
                       b.amount_paid,
                       b.payment_status,
                       u.name as customer_name,
                       CONCAT(dl.name, ' -> ', al.name) as route
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN trips t ON b.trip_id = t.id
                JOIN locations dl ON t.departure_location_id = dl.id
                JOIN locations al ON t.arrival_location_id = al.id
                WHERE b.booking_date BETWEEN :start_date AND :end_date
               ORDER BY b.booking_date DESC
                LIMIT 10
            ");
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $reports['recent_transactions'] = $this->db->resultSet();
            
            return $reports;
        } catch (Exception $e) {
            error_log("Error generating reports: " . $e->getMessage());
            return [];
        }
    }

    // public function addLocation($name, $code, $timezone) {
    //     $db = new Database();
    //     $db->query("INSERT INTO locations (name, code, timezone, createdAt, updatedAt) VALUES (:name, :code, :tz, NOW(), NOW())");
    //     $db->bind(':name', $name);
    //     $db->bind(':code', $code);
    //     $db->bind(':tz', $timezone);
    //     return $db->execute();
    // }
    public function addLocation($name, $code, $timezone) {
        $db = new Database();
        $db->query("INSERT INTO locations (name, code, timezone, createdAt, updatedAt) VALUES (:name, :code, :tz, NOW(), NOW())");
    
        $db->bind(':name', $name);
        $db->bind(':code', $code);
        $db->bind(':tz', $timezone);
    
        try {
            return $db->execute();
        } catch (PDOException $e) {
            $errorMessage = $e->getMessage();
            $errorCode = $e->getCode();
            // Check if it's a duplicate entry error (SQLSTATE 23000)
            if ($errorCode == 23000 && strpos($errorMessage, '1062 Duplicate entry') !== false) {
                return [
                    'success' => false,
                    'error' => 'Location already exists.'
                ];
            }
    
            return [
                'success' => false,
                'error' => 'Database error: ' . $e->getMessage()
            ];
        }
    }


    public function updateLocation($id, $name, $code, $timezone) {
        $db = new Database();
        // Step 1: Check for existing name or code with a different ID
        $db->query("SELECT id FROM locations WHERE (name = :name OR code = :code) AND id != :id");
        $db->bind(':name', $name);
        $db->bind(':code', $code);
        $db->bind(':id', $id);
        $existing = $db->single();
    
        if ($existing) {
            return [
                'success' => false,
                'message' => 'A location with this name or code already exists.'
            ];
        }
    
        // Step 2: Attempt to update with try-catch for duplicate safety
        try {
            $db->query("UPDATE locations SET name = :name, code = :code, timezone = :tz, updatedAt = NOW() WHERE id = :id");
            $db->bind(':id', $id);
            $db->bind(':name', $name);
            $db->bind(':code', $code);
            $db->bind(':tz', $timezone);
            $db->execute();
    
            return ['success' => true];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'success' => false,
                    'message' => 'Duplicate entry. A location with the same name or code already exists.'
                ];
            }
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }



    public function getAllLocations() {
        $db = new Database();
        $db->query("SELECT * FROM locations ORDER BY name ASC");
        return $db->resultSet();
    }

    public function saveSetting($name, $value, $type = 'string') {
        $db = new Database();
        $db->query("SELECT * FROM settings WHERE name = :name");
        $db->bind(':name', $name);
        $existing = $db->single();

        if ($existing) {
            $db->query("UPDATE settings SET value = :val, data_type = :type, updatedAt = NOW() WHERE name = :name");
        } else {
            $db->query("INSERT INTO settings (name, value, data_type, createdAt, updatedAt) VALUES (:name, :val, :type, NOW(), NOW())");
        }
        $db->bind(':name', $name);
        $db->bind(':val', $value);
        $db->bind(':type', $type);
        return $db->execute();
    }

    public function getSetting($name) {
        $db = new Database();
        $db->query("SELECT value FROM settings WHERE name = :name LIMIT 1");
        $db->bind(':name', $name);
        $row = $db->single();
        return $row ? $row['value'] : '';
    }

    public function updateUserRole($userId, $newRole) {
        $this->db->query("UPDATE users SET role = :role WHERE id = :id");
        $this->db->bind(':role', $newRole);
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }

    public function getAllUsers() {
        $this->db->query("SELECT id, name, email, phone, is_admin FROM users ORDER BY name ASC");
        return $this->db->resultSet();
    }

    public function getUserById($id) {
        $this->db->query("SELECT id, name, email, phone, is_admin FROM users WHERE id = :id LIMIT 1");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function findUserByEmail($email) {
        $this->db->query("SELECT id, name, email, phone, is_admin FROM users WHERE email = :email LIMIT 1");
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    public function createGuestUser($name, $email, $phone = null) {
        $this->db->query("INSERT INTO users (name, email, phone, role, password, created_at, updated_at, is_admin)
                         VALUES (:name, :email, :phone, :role, :password, :created_at, :updated_at, :is_admin)");
        $this->db->bind(':name', $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':phone', $phone ?: null);
        $this->db->bind(':role', 'customer');
        $this->db->bind(':password', password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT));
        $this->db->bind(':created_at', date('Y-m-d H:i:s'));
        $this->db->bind(':updated_at', date('Y-m-d H:i:s'));
        $this->db->bind(':is_admin', '0');

        if ($this->db->execute()) {
            return (int) $this->db->lastInsertId();
        }

        return false;
    }

    public function createOrGetCustomerForBooking($name, $email, $phone = null) {
        $existingUser = $this->findUserByEmail($email);
        if ($existingUser) {
            if ($phone && empty($existingUser['phone'])) {
                $this->db->query("UPDATE users SET phone = :phone, updated_at = :updated_at WHERE id = :id");
                $this->db->bind(':phone', $phone);
                $this->db->bind(':updated_at', date('Y-m-d H:i:s'));
                $this->db->bind(':id', $existingUser['id']);
                $this->db->execute();
            }

            return (int) $existingUser['id'];
        }

        return $this->createGuestUser($name, $email, $phone);
    }

    private function mapNotificationBooking($booking) {
        return [
            'id' => (int) $booking['id'],
            'booking_reference' => $booking['booking_reference'],
            'customer_name' => $booking['user_name'] ?: 'Guest customer',
            'route' => trim(($booking['departure_location'] ?: 'Unknown') . ' to ' . ($booking['arrival_location'] ?: 'Unknown')),
            'seat_number' => $booking['seat_number'],
            'amount' => money($booking['amount_paid']),
            'booking_date' => formatDate($booking['booking_date']),
            'booking_date_raw' => $booking['booking_date']
        ];
    }

    public function getNotificationFeed($limit = 6) {
        $this->db->query("SELECT b.id, b.booking_reference, b.booking_date, b.seat_number, b.amount_paid,
                         dl.name as departure_location, al.name as arrival_location, u.name as user_name
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN users u ON b.user_id = u.id
                         ORDER BY b.booking_date DESC, b.id DESC
                         LIMIT :limit");
        $this->db->bind(':limit', (int) $limit);
        $rows = $this->db->resultSet();
        return array_map([$this, 'mapNotificationBooking'], $rows);
    }

    public function getBookingsAfter($timestamp, $lastId = 0, $limit = 6) {
        $this->db->query("SELECT b.id, b.booking_reference, b.booking_date, b.seat_number, b.amount_paid,
                         dl.name as departure_location, al.name as arrival_location, u.name as user_name
                         FROM bookings b
                         LEFT JOIN trips t ON b.trip_id = t.id
                         LEFT JOIN locations dl ON t.departure_location_id = dl.id
                         LEFT JOIN locations al ON t.arrival_location_id = al.id
                         LEFT JOIN users u ON b.user_id = u.id
                         WHERE (b.booking_date > :since OR (b.booking_date = :since AND b.id > :last_id))
                         ORDER BY b.booking_date DESC, b.id DESC
                         LIMIT :limit");
        $this->db->bind(':since', $timestamp);
        $this->db->bind(':last_id', (int) $lastId);
        $this->db->bind(':limit', (int) $limit);
        $rows = $this->db->resultSet();
        return array_map([$this, 'mapNotificationBooking'], $rows);
    }

    public function getBookingInsights() {
        $insights = [
            'last_24_hours' => 0,
            'pending_payments' => 0,
            'confirmed_bookings' => 0,
            'cancelled_bookings' => 0
        ];

        $this->db->query("SELECT COUNT(*) as total FROM bookings WHERE booking_date >= DATE_SUB(NOW(), INTERVAL 1 DAY)");
        $result = $this->db->single();
        $insights['last_24_hours'] = (int) ($result['total'] ?? 0);

        $this->db->query("SELECT COUNT(*) as total FROM bookings WHERE payment_status = 'pending'");
        $result = $this->db->single();
        $insights['pending_payments'] = (int) ($result['total'] ?? 0);

        $this->db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'confirmed'");
        $result = $this->db->single();
        $insights['confirmed_bookings'] = (int) ($result['total'] ?? 0);

        $this->db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'cancelled'");
        $result = $this->db->single();
        $insights['cancelled_bookings'] = (int) ($result['total'] ?? 0);

        return $insights;
    }


}

function money($amount) {
    return html_entity_decode('&#8358;', ENT_QUOTES, 'UTF-8') . number_format((float) $amount, 2);
}



?>



