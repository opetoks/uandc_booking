<?php
require_once '../models/Booking.php';
require_once '../models/Trip.php';
require_once '../helpers/ResponseHelper.php';
require_once '../helpers/ValidationHelper.php';
require_once '../helpers/AuthHelper.php';

class BookingController {
    private $bookingModel;
    private $tripModel;
    
    public function __construct() {
        $this->bookingModel = new Booking();
        $this->tripModel = new Trip();
    }
    
    private function authenticateUser() {
        $headers = getallheaders();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
        
        if (!$token) {
            ResponseHelper::unauthorized('Token required');
        }
        
        $payload = AuthHelper::verifyJWT($token);
        if (!$payload) {
            ResponseHelper::unauthorized('Invalid token');
        }
        
        return $payload;
    }
    
    public function index() {
        $user = $this->authenticateUser();
        $bookings = $this->bookingModel->getUserBookings($user['user_id']);
        ResponseHelper::success($bookings);
    }
    
    public function show($id) {
        $booking = $this->bookingModel->findById($id);
        if (!$booking) {
            ResponseHelper::notFound('Booking not found');
        }
        ResponseHelper::success($booking);
    }
    
    public function showByReference($reference) {
        $booking = $this->bookingModel->findByReference($reference);
        if (!$booking) {
            ResponseHelper::notFound('Booking not found');
        }
        ResponseHelper::success($booking);
    }
    
    public function store() {
        $user = $this->authenticateUser();
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['trip_id', 'seat_number'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Check if trip exists
        $trip = $this->tripModel->findById($data['trip_id']);
        if (!$trip) {
            ResponseHelper::notFound('Trip not found');
        }
        
        // Check if seat is available
        if (!$this->bookingModel->isSeatAvailable($data['trip_id'], $data['seat_number'])) {
            ResponseHelper::error('Seat is already booked');
        }
        
        // Check if there are available seats
        $availableSeats = $this->tripModel->getAvailableSeats($data['trip_id']);
        if ($availableSeats <= 0) {
            ResponseHelper::error('No available seats on this trip');
        }
        
        // Add user ID and trip fare to booking data
        $data['user_id'] = $user['user_id'];
        $data['amount_paid'] = $trip['fare'];
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        $bookingId = $this->bookingModel->create($data);
        
        if ($bookingId) {
            $booking = $this->bookingModel->findById($bookingId);
            ResponseHelper::success($booking, 'Booking created successfully', 201);
        } else {
            ResponseHelper::serverError('Booking creation failed');
        }
    }
    
    public function updatePayment($id) {
        $booking = $this->bookingModel->findById($id);
        if (!$booking) {
            ResponseHelper::notFound('Booking not found');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['payment_status'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        $payment_method = $data['payment_method'] ?? null;
        
        if ($this->bookingModel->updatePaymentStatus($id, $data['payment_status'], $payment_method)) {
            $booking = $this->bookingModel->findById($id);
            ResponseHelper::success($booking, 'Payment status updated successfully');
        } else {
            ResponseHelper::serverError('Payment status update failed');
        }
    }
    
    public function cancel($id) {
        $user = $this->authenticateUser();
        $booking = $this->bookingModel->findById($id);
        
        if (!$booking) {
            ResponseHelper::notFound('Booking not found');
        }
        
        // Check if user owns this booking
        if ($booking['user_id'] != $user['user_id']) {
            ResponseHelper::forbidden('You can only cancel your own bookings');
        }
        
        if ($booking['status'] === 'cancelled') {
            ResponseHelper::error('Booking is already cancelled');
        }
        
        if ($this->bookingModel->cancelBooking($id)) {
            $booking = $this->bookingModel->findById($id);
            ResponseHelper::success($booking, 'Booking cancelled successfully');
        } else {
            ResponseHelper::serverError('Booking cancellation failed');
        }
    }
    
    public function getBookedSeats($trip_id) {
        $bookedSeats = $this->bookingModel->getBookedSeats($trip_id);
        ResponseHelper::success($bookedSeats);
    }
}
?>