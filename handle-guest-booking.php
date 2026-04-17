<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['trip_id'])) {
    $tripId = (int) $_POST['trip_id'];
    if ($tripId <= 0) {
        redirect('search.php');
    }

    $_SESSION['pending_trip_id'] = $tripId;
    $_SESSION['redirect_after_login'] = 'booking.php?trip_id=' . $tripId;
    redirect('login.php');
} else {
    redirect('search.php');
}
