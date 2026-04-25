<?php
require_once '../includes/header.php';
requireAdmin();

if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM users WHERE id = $id"));
    $new_status = ($user['status'] == 'active') ? 'blocked' : 'active';
    mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE id = $id");
    redirect('users.php');
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'customer'");
    redirect('users.php');
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-users"></i> Users</h2>
</div>

<div class="admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Bookings</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT u.*,
                              (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) as total_bookings
                              FROM users u
                              WHERE u.role = 'customer'
                              ORDER BY u.created_at DESC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0):
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><strong><?php echo $row['full_name']; ?></strong></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td>
                            <span class="badge bg-secondary" style="font-weight:400;">
                                <?php echo $row['total_bookings']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="users.php?toggle=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-toggle" title="Block/Unblock">
                                <?php if ($row['status'] == 'active'): ?>
                                    <i class="fas fa-ban"></i>
                                <?php else: ?>
                                    <i class="fas fa-check"></i>
                                <?php endif; ?>
                            </a>
                            <a href="users.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-delete" title="Delete"
                               onclick="return confirm('Delete this user?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-users d-block"></i>
                                <p>No customers found</p>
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