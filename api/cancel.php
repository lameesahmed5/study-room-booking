<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false]);
}

$bookingModel = new Booking($db);
$deleted = $bookingModel->cancel($_POST['id'], $_SESSION['user_id']);

jsonResponse(['success' => $deleted]);
