<?php
session_start();
date_default_timezone_set('Asia/Riyadh');

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Room.php';
require_once __DIR__ . '/../classes/Booking.php';

$database = new Database();
$db = $database->connect();

function e($text)
{
    return htmlspecialchars($text);
}

function redirect($page)
{
    header('Location: ' . $page);
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function requireStudent()
{
    if (!isLoggedIn() || isAdmin()) {
        redirect('login.php');
    }
}

function requireAdmin()
{
    if (!isAdmin()) {
        redirect('login.php');
    }
}

function getTimeSlots()
{
    return ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00'];
}

function isPastDate($date)
{
    return $date < date('Y-m-d');
}

function jsonResponse($data)
{
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
