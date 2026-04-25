<?php
require_once '../config/db.php';
require_once '../includes/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$show_id = $_POST['show_id'];
$selected_seats = $_POST['selected_seats'];
$total_amount = $_POST['total_amount'];
$payment_method = $_POST['payment_method'];
$user_id = $_SESSION['user_id'];

$seat_ids = explode(',', $selected_seats);

// Check if seats are still available
foreach ($seat_ids as $sid) {
    $check = mysqli_query($conn,
        "SELECT bd.id FROM booking_details bd 
         JOIN bookings b ON bd.booking_id = b.id 
         WHERE bd.seat_id = $sid 
         AND b.show_id = $show_id 
         AND b.booking_status != 'cancelled'");

    if (mysqli_num_rows($check) > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Some seats are already booked! Please try again.'
        ]);
        exit();
    }
}

// Create Booking
$booking_date = date('Y-m-d');
$query = "INSERT INTO bookings (user_id, show_id, total_amount, booking_status, booking_date) 
          VALUES ($user_id, $show_id, $total_amount, 'confirmed', '$booking_date')";

if (mysqli_query($conn, $query)) {
    $booking_id = mysqli_insert_id($conn);

    // Insert booking details
    foreach ($seat_ids as $sid) {
        $seat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM seats WHERE id = $sid"));
        $price = $seat['price'];

        mysqli_query($conn,
            "INSERT INTO booking_details (booking_id, seat_id, price) 
             VALUES ($booking_id, $sid, $price)");
    }

    // Generate Transaction ID
    $transaction_id = 'TXN' . strtoupper(uniqid()) . rand(100, 999);

    // Insert Payment
    mysqli_query($conn,
        "INSERT INTO payments (booking_id, amount, payment_method, transaction_id, payment_status) 
         VALUES ($booking_id, $total_amount, '$payment_method', '$transaction_id', 'success')");

    echo json_encode([
        'success' => true,
        'booking_id' => $booking_id,
        'transaction_id' => $transaction_id
    ]);

} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create booking'
    ]);
}
?>