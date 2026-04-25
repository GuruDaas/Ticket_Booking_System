<?php require_once '../includes/header.php'; ?>
<link href="../assets/css/customer.css" rel="stylesheet">

<?php
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$movie = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM movies WHERE id = $id AND status = 'active'"));
if (!$movie) redirect('movies.php');
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <?php if ($movie['poster']): ?>
            <img src="../assets/images/posters/<?php echo $movie['poster']; ?>"
                 class="detail-poster" alt="<?php echo $movie['title']; ?>">
        <?php else: ?>
            <div class="detail-poster-placeholder">
                <i class="fas fa-film"></i>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <h2 class="detail-title"><?php echo $movie['title']; ?></h2>

        <div class="detail-badges">
            <span class="badge bg-danger"><?php echo $movie['genre']; ?></span>
            <span class="badge bg-secondary"><?php echo $movie['language']; ?></span>
            <span class="badge bg-warning text-dark"><?php echo $movie['rating']; ?></span>
        </div>

        <div class="detail-info">
            <div class="detail-info-row">
                <span class="detail-info-label"><i class="fas fa-clock"></i> Duration</span>
                <span class="detail-info-value"><?php echo $movie['duration']; ?></span>
            </div>
            <div class="detail-info-row">
                <span class="detail-info-label"><i class="fas fa-language"></i> Language</span>
                <span class="detail-info-value"><?php echo $movie['language']; ?></span>
            </div>
            <div class="detail-info-row">
                <span class="detail-info-label"><i class="fas fa-star"></i> Rating</span>
                <span class="detail-info-value"><?php echo $movie['rating']; ?></span>
            </div>
            <div class="detail-info-row">
                <span class="detail-info-label"><i class="fas fa-calendar"></i> Release</span>
                <span class="detail-info-value">
                    <?php echo $movie['release_date'] ? date('d M Y', strtotime($movie['release_date'])) : 'N/A'; ?>
                </span>
            </div>
        </div>

        <div class="detail-description">
            <h5>Description</h5>
            <p><?php echo $movie['description'] ? $movie['description'] : 'No description available.'; ?></p>
        </div>

        <div class="mt-4">
            <?php if (isLoggedIn() && isCustomer()): ?>
                <a href="show-selection.php?movie_id=<?php echo $movie['id']; ?>"
                   class="btn btn-danger btn-lg">
                    <i class="fas fa-ticket-alt"></i> Book Now
                </a>
            <?php elseif (!isLoggedIn()): ?>
                <a href="../auth/login.php" class="btn btn-danger btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Login to Book
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>