<?php
require_once '../models/Location.php';
require_once '../helpers/ResponseHelper.php';
require_once '../helpers/ValidationHelper.php';

class LocationController {
    private $locationModel;
    
    public function __construct() {
        $this->locationModel = new Location();
    }
    
    public function index() {
        $locations = $this->locationModel->getAll();
        ResponseHelper::success($locations);
    }
    
    public function show($id) {
        $location = $this->locationModel->findById($id);
        if (!$location) {
            ResponseHelper::notFound('Location not found');
        }
        ResponseHelper::success($location);
    }
    
    public function store() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['name', 'code'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        $locationId = $this->locationModel->create($data);
        
        if ($locationId) {
            $location = $this->locationModel->findById($locationId);
            ResponseHelper::success($location, 'Location created successfully', 201);
        } else {
            ResponseHelper::serverError('Location creation failed');
        }
    }
    
    public function update($id) {
        $location = $this->locationModel->findById($id);
        if (!$location) {
            ResponseHelper::notFound('Location not found');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['name', 'code'];
        $errors = ValidationHelper::validateRequired($required, $data);
        
        if (!empty($errors)) {
            ResponseHelper::validationError($errors);
        }
        
        // Sanitize input
        $data = ValidationHelper::sanitizeInput($data);
        
        if ($this->locationModel->update($id, $data)) {
            $location = $this->locationModel->findById($id);
            ResponseHelper::success($location, 'Location updated successfully');
        } else {
            ResponseHelper::serverError('Location update failed');
        }
    }
    
    public function delete($id) {
        $location = $this->locationModel->findById($id);
        if (!$location) {
            ResponseHelper::notFound('Location not found');
        }
        
        if ($this->locationModel->delete($id)) {
            ResponseHelper::success(null, 'Location deleted successfully');
        } else {
            ResponseHelper::serverError('Location deletion failed');
        }
    }
}
?>