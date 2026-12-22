<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً.']);
}

$roomId = $_GET['room_id'];
$date = $_GET['date'];

if (isPastDate($date)) {
    jsonResponse(['success' => false, 'message' => 'لا يمكن الحجز في تاريخ سابق.']);
}

$bookingModel = new Booking($db);
$bookedTimes = $bookingModel->getBookedTimes($roomId, $date);

$slots = [];
foreach (getTimeSlots() as $time) {
    $slots[] = ['time' => $time, 'available' => !in_array($time, $bookedTimes)];
}

jsonResponse(['success' => true, 'slots' => $slots]);
