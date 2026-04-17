<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

$bookingSystem = new BookingSystem();
$bootstrap = isset($_GET['bootstrap']);
$since = $_GET['since'] ?? null;
$lastId = (int) ($_GET['last_id'] ?? 0);

$feed = $bookingSystem->getNotificationFeed(6);
$latest = !empty($feed) ? $feed[0] : null;
$newItems = [];

if (!$bootstrap && $since) {
    $newItems = $bookingSystem->getBookingsAfter($since, $lastId, 6);
}

echo json_encode([
    'success' => true,
    'latest' => $latest ? [
        'id' => (int) $latest['id'],
        'date' => $latest['booking_date_raw']
    ] : null,
    'feed' => $feed,
    'new_items' => $newItems
]);
