<?php
require_once '../controllers/BookingController.php';

$controller = new BookingController();
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '/';

// Parse path
$pathParts = explode('/', trim($path, '/'));
$id = isset($pathParts[0]) && is_numeric($pathParts[0]) ? $pathParts[0] : null;
$action = isset($pathParts[1]) ? $pathParts[1] : null;

// Handle special routes
if ($pathParts[0] === 'reference' && isset($pathParts[1])) {
    if ($method === 'GET') {
        $controller->showByReference($pathParts[1]);
        exit;
    }
}

if ($pathParts[0] === 'trip' && isset($pathParts[1]) && $pathParts[2] === 'seats') {
    if ($method === 'GET') {
        $controller->getBookedSeats($pathParts[1]);
        exit;
    }
}

switch ($method) {
    case 'GET':
        if ($id) {
            $controller->show($id);
        } else {
            $controller->index();
        }
        break;
        
    case 'POST':
        if (!$id) {
            $controller->store();
        } else {
            ResponseHelper::error('Method not allowed', 405);
        }
        break;
        
    case 'PUT':
        if ($id && $action === 'payment') {
            $controller->updatePayment($id);
        } else {
            ResponseHelper::error('Invalid endpoint', 400);
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->cancel($id);
        } else {
            ResponseHelper::error('ID required for cancellation', 400);
        }
        break;
        
    default:
        ResponseHelper::error('Method not allowed', 405);
}
?>