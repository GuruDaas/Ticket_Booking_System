<?php
require_once '../includes/header.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poster FROM movies WHERE id = $id"));
    if ($movie['poster'] && file_exists('../assets/images/posters/' . $movie['poster'])) {
        unlink('../assets/images/posters/' . $movie['poster']);
    }
    mysqli_query($conn, "DELETE FROM movies WHERE id = $id");
    redirect('movies.php');
}

if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM movies WHERE id = $id"));
    $new_status = ($movie['status'] == 'active') ? 'inactive' : 'active';
    mysqli_query($conn, "UPDATE movies SET status = '$new_status' WHERE id = $id");
    redirect('movies.php');
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-film"></i> Movies</h2>
    <a href="movies-add.php" class="btn btn-danger btn-sm">
        <i class="fas fa-plus"></i> Add Movie
    </a>
</div>

<div class="admin-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Poster</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Duration</th>
                        <th>Language</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM movies ORDER BY created_at DESC");

                    if (mysqli_num_rows($result) > 0):
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td>
                            <?php if ($row['poster']): ?>
                                <img src="../assets/images/posters/<?php echo $row['poster']; ?>"
                                     class="poster-thumb">
                            <?php else: ?>
                                <div class="poster-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo $row['title']; ?></strong></td>
                        <td><?php echo $row['genre']; ?></td>
                        <td><?php echo $row['duration']; ?></td>
                        <td><?php echo $row['language']; ?></td>
                        <td><?php echo $row['rating']; ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="movies-edit.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="movies.php?toggle=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-toggle" title="Toggle Status">
                                <i class="fas fa-power-off"></i>
                            </a>
                            <a href="movies.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-action btn-delete" title="Delete"
                               onclick="return confirm('Delete this movie?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-film d-block"></i>
                                <p>No movies found. Add your first movie!</p>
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