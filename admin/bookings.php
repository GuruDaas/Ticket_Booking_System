<?php
require_once '../includes/header.php';
requireAdmin();

if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    mysqli_query($conn, "UPDATE bookings SET booking_status = 'cancelled' WHERE id = $id");
    mysqli_query($conn, "UPDATE payments SET payment_status = 'failed' WHERE booking_id = $id");
    redirect('bookings.php');
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-ticket-alt"></i> Bookings</h2>
</div>

<div class="admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Movie</th>
                        <th>Show</th>
                        <th>Seats</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT b.*, u.full_name, u.email,
                              m.title, s.show_date, s.show_time
                              FROM bookings b
                              JOIN users u ON b.user_id = u.id
                              JOIN shows s ON b.show_id = s.id
                              JOIN movies m ON s.movie_id = m.id
                              ORDER BY b.created_at DESC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0):
                        while ($row = mysqli_fetch_assoc($result)):
                            $seats_q = mysqli_query($conn,
                                "SELECT st.row_name, st.seat_number
                                 FROM booking_details bd
                                 JOIN seats st ON bd.seat_id = st.id
                                 WHERE bd.booking_id = " . $row['id']);
                            $seat_list = [];
                            while ($s = mysqli_fetch_assoc($seats_q)) {
                                $seat_list[] = $s['row_name'] . $s['seat_number'];
                            }
                    ?>
                    <tr>
                        <td>#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <strong><?php echo $row['full_name']; ?></strong><br>
                            <small style="color:var(--text-light);"><?php echo $row['email']; ?></small>
                        </td>
                        <td><?php echo $row['title']; ?></td>
                        <td>
                            <?php echo date('d M', strtotime($row['show_date'])); ?><br>
                            <small style="color:var(--text-light);"><?php echo $row['show_time']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-secondary" style="font-weight:400;">
                                <?php echo implode(', ', $seat_list); ?>
                            </span>
                        </td>
                        <td><strong>Rs.<?php echo number_format($row['total_amount']); ?></strong></td>
                        <td>
                            <span class="status-badge status-<?php echo $row['booking_status']; ?>">
                                <?php echo ucfirst($row['booking_status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
                        <td>
                            <?php if ($row['booking_status'] == 'confirmed'): ?>
                            <a href="bookings.php?cancel=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-cancel"
                               onclick="return confirm('Cancel this booking?')">
                                <i class="fas fa-times"></i>
                            </a>
                            <?php else: ?>
                            <span style="color:#ddd;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-ticket-alt d-block"></i>
                                <p>No bookings found</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>