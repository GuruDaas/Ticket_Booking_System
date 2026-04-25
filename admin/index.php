<?php
require_once '../includes/header.php';
requireAdmin();
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<!-- Page Header -->
<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
    <span style="font-size:0.85rem; color:var(--text-light);">
        Welcome back, <?php echo $_SESSION['full_name']; ?>
    </span>
</div>

<?php
$total_movies = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as count FROM movies"))['count'];

$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as count FROM bookings"))['count'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(total_amount), 0) as total FROM bookings 
     WHERE booking_status = 'confirmed'"))['total'];

$total_users = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as count FROM users WHERE role = 'customer'"))['count'];
?>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="stats-card bg-gradient-red">
            <div class="stats-icon"><i class="fas fa-film"></i></div>
            <div class="stats-number"><?php echo $total_movies; ?></div>
            <div class="stats-label">Total Movies</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="stats-card bg-gradient-green">
            <div class="stats-icon"><i class="fas fa-ticket-alt"></i></div>
            <div class="stats-number"><?php echo $total_bookings; ?></div>
            <div class="stats-label">Total Bookings</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="stats-card bg-gradient-blue">
            <div class="stats-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stats-number">Rs.<?php echo number_format($total_revenue); ?></div>
            <div class="stats-label">Total Revenue</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="stats-card bg-gradient-orange">
            <div class="stats-icon"><i class="fas fa-users"></i></div>
            <div class="stats-number"><?php echo $total_users; ?></div>
            <div class="stats-label">Customers</div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="admin-card">
    <div class="card-header">
        <i class="fas fa-clock"></i> Recent Bookings
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Movie</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT b.*, u.full_name, m.title 
                              FROM bookings b 
                              JOIN users u ON b.user_id = u.id 
                              JOIN shows s ON b.show_id = s.id 
                              JOIN movies m ON s.movie_id = m.id 
                              ORDER BY b.created_at DESC LIMIT 10";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0):
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td>#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td>Rs.<?php echo number_format($row['total_amount']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $row['booking_status']; ?>">
                                <?php echo ucfirst($row['booking_status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-inbox d-block"></i>
                                <p>No bookings yet</p>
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