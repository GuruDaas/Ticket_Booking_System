<?php
require_once '../config/db.php';

header('Content-Type: application/json');

$show_id = isset($_GET['show_id']) ? $_GET['show_id'] : 0;

// Get all seats
$query = "SELECT * FROM seats ORDER BY row_name, seat_number";
$result = mysqli_query($conn, $query);

// Get booked seats for this show
$booked_query = "SELECT bd.seat_id 
                 FROM booking_details bd 
                 JOIN bookings b ON bd.booking_id = b.id 
                 WHERE b.show_id = $show_id 
                 AND b.booking_status != 'cancelled'";
$booked_result = mysqli_query($conn, $booked_query);

$booked_seats = [];
while ($row = mysqli_fetch_assoc($booked_result)) {
    $booked_seats[] = $row['seat_id'];
}

$seats = [];
while ($seat = mysqli_fetch_assoc($result)) {
    $seat['is_booked'] = in_array($seat['id'], $booked_seats) ? true : false;
    $seats[] = $seat;
}

echo json_encode($seats);
?>