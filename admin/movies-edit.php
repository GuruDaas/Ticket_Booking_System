<?php
require_once '../includes/header.php';
requireAdmin();

$error = '';
$success = '';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id = $id"));
if (!$movie) redirect('movies.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre = $_POST['genre'];
    $duration = trim($_POST['duration']);
    $language = $_POST['language'];
    $rating = $_POST['rating'];
    $release_date = $_POST['release_date'];
    $poster_name = $movie['poster'];

    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, $allowed)) {
            if ($movie['poster'] && file_exists('../assets/images/posters/' . $movie['poster'])) {
                unlink('../assets/images/posters/' . $movie['poster']);
            }
            $poster_name = time() . '_' . uniqid() . '.' . $file_ext;
            move_uploaded_file($_FILES['poster']['tmp_name'],
                '../assets/images/posters/' . $poster_name);
        } else {
            $error = "Only JPG, JPEG, PNG, WEBP files allowed!";
        }
    }

    if (empty($error)) {
        if (empty($title) || empty($genre) || empty($duration)) {
            $error = "Title, Genre and Duration are required!";
        } else {
            $query = "UPDATE movies SET
                      title = '$title', poster = '$poster_name',
                      description = '$description', genre = '$genre',
                      duration = '$duration', language = '$language',
                      rating = '$rating', release_date = '$release_date'
                      WHERE id = $id";
            if (mysqli_query($conn, $query)) {
                $success = "Movie updated successfully!";
                $movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id = $id"));
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-edit"></i> Edit Movie</h2>
    <a href="movies.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
</div>
<?php endif; ?>

<?php if (!empty($success)): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="card-header">
        <i class="fas fa-film"></i> Edit: <?php echo $movie['title']; ?>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Movie Title *</label>
                    <input type="text" name="title" class="form-control"
                        value="<?php echo $movie['title']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Poster Image</label>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                    <?php if ($movie['poster']): ?>
                    <div class="mt-2">
                        <img src="../assets/images/posters/<?php echo $movie['poster']; ?>"
                             class="poster-thumb">
                        <small class="text-muted ms-2">Current poster</small>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Genre *</label>
                    <select name="genre" class="form-select" required>
                        <?php
                        $genres = ['Action','Comedy','Drama','Horror','Romance','Thriller','Sci-Fi','Animation'];
                        foreach ($genres as $g):
                        ?>
                        <option value="<?php echo $g; ?>"
                            <?php echo $movie['genre'] == $g ? 'selected' : ''; ?>>
                            <?php echo $g; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Duration *</label>
                    <input type="text" name="duration" class="form-control"
                        value="<?php echo $movie['duration']; ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Language</label>
                    <select name="language" class="form-select">
                        <?php
                        $langs = ['Urdu','English','Hindi','Punjabi'];
                        foreach ($langs as $l):
                        ?>
                        <option value="<?php echo $l; ?>"
                            <?php echo $movie['language'] == $l ? 'selected' : ''; ?>>
                            <?php echo $l; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select">
                        <?php
                        $ratings = ['PG','PG-13','18+','G'];
                        foreach ($ratings as $r):
                        ?>
                        <option value="<?php echo $r; ?>"
                            <?php echo $movie['rating'] == $r ? 'selected' : ''; ?>>
                            <?php echo $r; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Release Date</label>
                    <input type="date" name="release_date" class="form-control"
                        value="<?php echo $movie['release_date']; ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                    ><?php echo $movie['description']; ?></textarea>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Update Movie
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>