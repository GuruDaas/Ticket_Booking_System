<?php
require_once '../includes/header.php';
requireCustomer();

$booking_id = isset($_GET['booking_id']) ? $_GET['booking_id'] : 0;

$booking = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT b.*, u.full_name, u.email,
            m.title, s.show_date, s.show_time,
            p.transaction_id, p.payment_method
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN shows s ON b.show_id = s.id
     JOIN movies m ON s.movie_id = m.id
     LEFT JOIN payments p ON p.booking_id = b.id
     WHERE b.id = $booking_id AND b.user_id = " . $_SESSION['user_id']));

if (!$booking) redirect('my-bookings.php');

$seats_result = mysqli_query($conn,
    "SELECT st.row_name, st.seat_number FROM booking_details bd
     JOIN seats st ON bd.seat_id = st.id WHERE bd.booking_id = $booking_id");
$seats = [];
while ($s = mysqli_fetch_assoc($seats_result)) {
    $seats[] = $s['row_name'] . $s['seat_number'];
}
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<div class="confirm-wrapper">
    <div class="success-section">

        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h2>Booking Confirmed!</h2>
        <p class="success-msg">Your tickets have been booked successfully</p>

        <!-- Ticket -->
        <div class="ticket">
            <div class="ticket-header">
                <h6><i class="fas fa-film"></i> CineBook</h6>
                <h4><?php echo $booking['title']; ?></h4>
            </div>

            <div class="ticket-row">
                <span class="ticket-label">Booking ID</span>
                <span class="ticket-value">#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Customer</span>
                <span class="ticket-value"><?php echo $booking['full_name']; ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Date</span>
                <span class="ticket-value"><?php echo date('d M Y', strtotime($booking['show_date'])); ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Time</span>
                <span class="ticket-value"><?php echo $booking['show_time']; ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Seats</span>
                <span class="ticket-value"><?php echo implode(', ', $seats); ?></span>
            </div>

            <div class="ticket-divider"></div>

            <div class="ticket-row">
                <span class="ticket-label">Amount</span>
                <span class="ticket-value">Rs. <?php echo number_format($booking['total_amount']); ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Payment</span>
                <span class="ticket-value"><?php echo $booking['payment_method']; ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Transaction</span>
                <span class="ticket-value"><?php echo $booking['transaction_id']; ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Status</span>
                <span class="ticket-value">
                    <span class="badge bg-success" style="font-size:0.72rem;">Confirmed</span>
                </span>
            </div>
        </div>

        <!-- Actions -->
        <div class="confirm-actions">
            <button class="btn btn-outline-custom" onclick="window.print()">
                <i class="fas fa-print"></i> Print Ticket
            </button>
            <a href="my-bookings.php" class="btn btn-danger">
                <i class="fas fa-list"></i> My Bookings
            </a>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>