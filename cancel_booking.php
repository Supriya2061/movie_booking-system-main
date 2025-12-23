<?php
session_start();
require 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false, 'message'=>'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$booking_id = $data['booking_id'] ?? 0;

if (!$booking_id) {
    echo json_encode(['success'=>false, 'message'=>'Invalid booking ID']);
    exit;
}

// Check if booking belongs to this user
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    echo json_encode(['success'=>false, 'message'=>'Booking not found']);
    exit;
}

// Delete booking
$stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
if ($stmt->execute([$booking_id])) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Database error']);
}
