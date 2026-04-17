<?php
require_once '../controllers/AuthController.php';

$controller = new AuthController();
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '/';

switch ($method) {
    case 'POST':
        if ($path === '/register') {
            $controller->register();
        } elseif ($path === '/login') {
            $controller->login();
        } else {
            ResponseHelper::notFound('Endpoint not found');
        }
        break;
        
    case 'GET':
        if ($path === '/profile') {
            $controller->profile();
        } else {
            ResponseHelper::notFound('Endpoint not found');
        }
        break;
        
    case 'PUT':
        if ($path === '/profile') {
            $controller->updateProfile();
        } else {
            ResponseHelper::notFound('Endpoint not found');
        }
        break;
        
    default:
        ResponseHelper::error('Method not allowed', 405);
}
?>