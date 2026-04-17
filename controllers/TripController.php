<?php
require_once '../models/Trip.php';
require_once '../helpers/ResponseHelper.php';
require_once '../helpers/ValidationHelper.php';
require_once '../helpers/AuthHelper.php';

class TripController {
    private $tripModel;
    
    public function __construct() {
        $this->tripModel = new Trip();
    }
    
    public function index() {
        $trips = $this->tripModel->getAll();
        ResponseHelper::success($trips);
    }
    
    public function search() {
        $departure_location_id = $_GET['departure_location_id'] ?? null;
        $arrival_location_id = $_GET['arrival_location_id'] ?? null;
        $departure_date = $_GET['departure_date'] ?? null;
        
        if (!$departure_location_id || !$arrival_location_id) {
            ResponseHelper::error('Departure and arrival locations are required');
        }
        
        $trips = $this->tripModel->searchTrips($departure_location_id, $arrival_location_id, $departure_date);
        ResponseHelper::success($trips);
    }
    
    public function show($id) {
        $trip = $this->tripModel->findById($id);
        if (!$trip) {
            ResponseHelper::notFound('Trip not found');
        }
        
        // Get available seats
        $availableSeats = $this->tripModel->getAvailableSeats($id);
        $trip['available_seats'] = $availableSeats;
        
        ResponseHelper::success($trip);
    }
    
    public function store() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['bus_id', 'driver_id', 'departure_location_id', 'arrival_location_id', 
                    'departure_time', 'estimated_arrival', 'fare'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        // Validate datetime format
        if (isset($data['departure_time']) && !ValidationHelper::validateDate($data['departure_time'])) {
            $errors['departure_time'] = 'Invalid departure time format';
        }
        
        if (isset($data['estimated_arrival']) && !ValidationHelper::validateDate($data['estimated_arrival'])) {
            $errors['estimated_arrival'] = 'Invalid estimated arrival format';
        }
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        $tripId = $this->tripModel->create($data);
        
        if ($tripId) {
            $trip = $this->tripModel->findById($tripId);
            ResponseHelper::success($trip, 'Trip created successfully', 201);
        } else {
            ResponseHelper::serverError('Trip creation failed');
        }
    }
    
    public function update($id) {
        $trip = $this->tripModel->findById($id);
        if (!$trip) {
            ResponseHelper::notFound('Trip not found');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['bus_id', 'driver_id', 'departure_location_id', 'arrival_location_id', 
                    'departure_time', 'estimated_arrival', 'fare', 'status'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        if ($this->tripModel->update($id, $data)) {
            $trip = $this->tripModel->findById($id);
            ResponseHelper::success($trip, 'Trip updated successfully');
        } else {
            ResponseHelper::serverError('Trip update failed');
        }
    }
    
    public function delete($id) {
        $trip = $this->tripModel->findById($id);
        if (!$trip) {
            ResponseHelper::notFound('Trip not found');
        }
        
        if ($this->tripModel->delete($id)) {
            ResponseHelper::success(null, 'Trip deleted successfully');
        } else {
            ResponseHelper::serverError('Trip deletion failed');
        }
    }
}
?>