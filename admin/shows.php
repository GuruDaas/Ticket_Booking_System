<?php
require_once '../includes/header.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM shows WHERE id = $id");
    redirect('shows.php');
}

if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $show = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM shows WHERE id = $id"));
    $new_status = ($show['status'] == 'active') ? 'inactive' : 'active';
    mysqli_query($conn, "UPDATE shows SET status = '$new_status' WHERE id = $id");
    redirect('shows.php');
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-clock"></i> Shows</h2>
    <a href="shows-add.php" class="btn btn-danger btn-sm">
        <i class="fas fa-plus"></i> Add Show
    </a>
</div>

<div class="admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Movie</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT s.*, m.title
                              FROM shows s
                              JOIN movies m ON s.movie_id = m.id
                              ORDER BY s.show_date DESC, s.show_time ASC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0):
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><strong><?php echo $row['title']; ?></strong></td>
                        <td><?php echo date('d M Y', strtotime($row['show_date'])); ?></td>
                        <td>
                            <span class="badge bg-secondary" style="font-weight:400;">
                                <?php echo $row['show_time']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="shows-edit.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="shows.php?toggle=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-toggle">
                                <i class="fas fa-power-off"></i>
                            </a>
                            <a href="shows.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-delete"
                               onclick="return confirm('Delete this show?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-clock d-block"></i>
                                <p>No shows found. Add your first show!</p>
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