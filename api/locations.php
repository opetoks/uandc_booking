<?php
require_once '../controllers/LocationController.php';

$controller = new LocationController();
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '/';

// Parse ID from path
$pathParts = explode('/', trim($path, '/'));
$id = isset($pathParts[0]) && is_numeric($pathParts[0]) ? $pathParts[0] : null;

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
        if ($id) {
            $controller->update($id);
        } else {
            ResponseHelper::error('ID required for update', 400);
        }
        break;
        
    case 'DELETE':
        if ($id) {
            $controller->delete($id);
        } else {
            ResponseHelper::error('ID required for delete', 400);
        }
        break;
        
    default:
        ResponseHelper::error('Method not allowed', 405);
}
?>