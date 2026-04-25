<?php require_once '../includes/header.php'; ?>
<link href="../assets/css/customer.css" rel="stylesheet">

<div class="section-heading">
    <i class="fas fa-film"></i> All Movies
</div>

<!-- Genre Filter -->
<div class="genre-filter">
    <a href="movies.php" class="btn <?php echo !isset($_GET['genre']) ? 'active' : ''; ?>">All</a>
    <?php
    $genres = ['Action','Comedy','Drama','Horror','Romance','Thriller','Sci-Fi','Animation'];
    foreach ($genres as $g):
    ?>
    <a href="movies.php?genre=<?php echo $g; ?>"
       class="btn <?php echo (isset($_GET['genre']) && $_GET['genre'] == $g) ? 'active' : ''; ?>">
        <?php echo $g; ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="row">
    <?php
    $where = "WHERE status = 'active'";
    if (isset($_GET['genre']) && !empty($_GET['genre'])) {
        $genre = $_GET['genre'];
        $where .= " AND genre = '$genre'";
    }

    $result = mysqli_query($conn, "SELECT * FROM movies $where ORDER BY created_at DESC");

    if (mysqli_num_rows($result) > 0):
        while ($movie = mysqli_fetch_assoc($result)):
    ?>
    <div class="col-lg-3 col-md-4 col-6 mb-4">
        <div class="card movie-card">
            <?php if ($movie['poster']): ?>
                <img src="../assets/images/posters/<?php echo $movie['poster']; ?>"
                     class="poster-img" alt="<?php echo $movie['title']; ?>">
            <?php else: ?>
                <div class="no-poster"><i class="fas fa-film"></i></div>
            <?php endif; ?>

            <div class="card-body">
                <h5 class="movie-title"><?php echo $movie['title']; ?></h5>
                <div class="movie-meta">
                    <span class="badge bg-danger"><?php echo $movie['genre']; ?></span>
                    <span class="badge bg-secondary"><?php echo $movie['language']; ?></span>
                </div>
                <div class="movie-info">
                    <i class="fas fa-clock"></i> <?php echo $movie['duration']; ?>
                    &nbsp;·&nbsp;
                    <i class="fas fa-star"></i> <?php echo $movie['rating']; ?>
                </div>
                <a href="movie-detail.php?id=<?php echo $movie['id']; ?>"
                   class="btn btn-danger w-100">
                    View Details
                </a>
            </div>
        </div>
    </div>
    <?php
        endwhile;
    else:
    ?>
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No movies found.
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>