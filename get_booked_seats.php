<?php
// get_booked_seats.php
require 'config.php';
$movie_id = intval($_GET['movie_id']);
$show_date = $_GET['show_date'] ?? null;
$show_time = $_GET['show_time'] ?? null;

if (!$movie_id || !$show_date || !$show_time) {
    echo json_encode(['booked' => []]);
    exit;
}

$stmt = $pdo->prepare("SELECT seat_numbers FROM bookings WHERE movie_id=? AND show_date=? AND show_time=?");
$stmt->execute([$movie_id, $show_date, $show_time]);
$booked = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $booked = array_merge($booked, explode(',', $row['seat_numbers']));
}

echo json_encode(['booked' => $booked]);
