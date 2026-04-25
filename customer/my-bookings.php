<?php
require_once '../includes/header.php';
requireCustomer();

if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    $booking = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT b.*, s.show_date FROM bookings b
         JOIN shows s ON b.show_id = s.id
         WHERE b.id = $id AND b.user_id = " . $_SESSION['user_id']));

    if ($booking && $booking['booking_status'] == 'confirmed' &&
        $booking['show_date'] >= date('Y-m-d')) {
        mysqli_query($conn, "UPDATE bookings SET booking_status = 'cancelled' WHERE id = $id");
        mysqli_query($conn, "UPDATE payments SET payment_status = 'failed' WHERE booking_id = $id");
    }
    redirect('my-bookings.php');
}
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<div class="section-heading">
    <i class="fas fa-ticket-alt"></i> My Bookings
</div>

<?php
$result = mysqli_query($conn,
    "SELECT b.*, m.title, m.poster, s.show_date, s.show_time,
            p.transaction_id, p.payment_method
     FROM bookings b
     JOIN shows s ON b.show_id = s.id
     JOIN movies m ON s.movie_id = m.id
     LEFT JOIN payments p ON p.booking_id = b.id
     WHERE b.user_id = " . $_SESSION['user_id'] . "
     ORDER BY b.created_at DESC");

if (mysqli_num_rows($result) > 0):
    while ($row = mysqli_fetch_assoc($result)):
        $seats_q = mysqli_query($conn,
            "SELECT st.row_name, st.seat_number FROM booking_details bd
             JOIN seats st ON bd.seat_id = st.id
             WHERE bd.booking_id = " . $row['id']);
        $seat_list = [];
        while ($s = mysqli_fetch_assoc($seats_q)) {
            $seat_list[] = $s['row_name'] . $s['seat_number'];
        }
?>

<div class="booking-item">
    <div class="booking-item-header header-<?php echo $row['booking_status']; ?>">
        <span>
            <i class="fas fa-ticket-alt"></i>
            #<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?>
        </span>
        <span class="status-badge">
            <?php echo ucfirst($row['booking_status']); ?>
        </span>
    </div>

    <div class="booking-item-body">
        <?php if ($row['poster']): ?>
            <img src="../assets/images/posters/<?php echo $row['poster']; ?>"
                 class="booking-poster">
        <?php else: ?>
            <div class="booking-poster-placeholder">
                <i class="fas fa-film"></i>
            </div>
        <?php endif; ?>

        <div class="booking-details">
            <h5><?php echo $row['title']; ?></h5>
            <div class="booking-meta">
                <i class="fas fa-calendar"></i>
                <?php echo date('d M Y', strtotime($row['show_date'])); ?>
                &nbsp;·&nbsp;
                <i class="fas fa-clock"></i>
                <?php echo $row['show_time']; ?>
            </div>
            <div class="booking-meta">
                <i class="fas fa-chair"></i>
                <?php echo implode(', ', $seat_list); ?>
            </div>
            <div class="booking-txn">
                <i class="fas fa-credit-card"></i> <?php echo $row['payment_method']; ?>
                &nbsp;·&nbsp;
                TXN: <?php echo $row['transaction_id']; ?>
            </div>
        </div>

        <div class="booking-amount">
            <h4>Rs. <?php echo number_format($row['total_amount']); ?></h4>
            <?php if ($row['booking_status'] == 'confirmed' &&
                      $row['show_date'] >= date('Y-m-d')): ?>
                <a href="booking-confirm.php?booking_id=<?php echo $row['id']; ?>"
                   class="btn btn-outline-custom btn-sm">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="my-bookings.php?cancel=<?php echo $row['id']; ?>"
                   class="btn btn-outline-custom btn-sm" style="border-color:#e74c3c; color:#e74c3c;"
                   onclick="return confirm('Cancel this booking?')">
                    <i class="fas fa-times"></i> Cancel
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
    endwhile;
else:
?>
<div class="empty-bookings">
    <i class="fas fa-ticket-alt d-block"></i>
    <h4>No bookings yet</h4>
    <p>Start by booking your first movie ticket!</p>
    <a href="movies.php" class="btn btn-danger">
        <i class="fas fa-film"></i> Browse Movies
    </a>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>