<?php
require_once '../models/User.php';
require_once '../helpers/ResponseHelper.php';
require_once '../helpers/ValidationHelper.php';
require_once '../helpers/AuthHelper.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['name', 'email', 'password'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        // Validate email format
        if (isset($data['email']) && !ValidationHelper::validateEmail($data['email'])) {
            $errors['email'] = 'Invalid email format';
        }
        
        // Validate password length
        if (isset($data['password']) && !ValidationHelper::validateLength($data['password'], 6)) {
            $errors['password'] = 'Password must be at least 6 characters';
        }
        
        // Check if email already exists
        if (isset($data['email']) && $this->userModel->findByEmail($data['email'])) {
            $errors['email'] = 'Email already exists';
        }
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        $userId = $this->userModel->register($data);
        
        if ($userId) {
            $user = $this->userModel->findById($userId);
            ResponseHelper::success($user, 'User registered successfully', 201);
        } else {
            ResponseHelper::serverError('Registration failed');
        }
    }
    
    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['email', 'password'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        $user = $this->userModel->login($data['email'], $data['password']);
        
        if ($user) {
            // Generate JWT token
            $token = AuthHelper::createJWT([
                'user_id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name']
            ]);
            
            ResponseHelper::success([
                'user' => $user,
                'token' => $token
            ], 'Login successful');
        } else {
            ResponseHelper::unauthorized('Invalid credentials');
        }
    }
    
    public function profile() {
        $headers = getallheaders();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
        
        if (!$token) {
            ResponseHelper::unauthorized('Token required');
        }
        
        $payload = AuthHelper::verifyJWT($token);
        if (!$payload) {
            ResponseHelper::unauthorized('Invalid token');
        }
        
        $user = $this->userModel->findById($payload['user_id']);
        if (!$user) {
            ResponseHelper::notFound('User not found');
        }
        
        ResponseHelper::success($user);
    }
    
    public function updateProfile() {
        $headers = getallheaders();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
        
        if (!$token) {
            ResponseHelper::unauthorized('Token required');
        }
        
        $payload = AuthHelper::verifyJWT($token);
        if (!$payload) {
            ResponseHelper::unauthorized('Invalid token');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['name'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        if ($this->userModel->updateProfile($payload['user_id'], $data)) {
            $user = $this->userModel->findById($payload['user_id']);
            ResponseHelper::success($user, 'Profile updated successfully');
        } else {
            ResponseHelper::serverError('Profile update failed');
        }
    }
}
?>