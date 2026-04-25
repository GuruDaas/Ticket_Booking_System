<?php
require_once '../includes/header.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre = $_POST['genre'];
    $duration = trim($_POST['duration']);
    $language = $_POST['language'];
    $rating = $_POST['rating'];
    $release_date = $_POST['release_date'];
    $poster_name = '';

    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, $allowed)) {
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
            $query = "INSERT INTO movies (title, poster, description, genre, duration, language, rating, release_date)
                      VALUES ('$title', '$poster_name', '$description', '$genre', '$duration', '$language', '$rating', '$release_date')";
            if (mysqli_query($conn, $query)) {
                $success = "Movie added successfully!";
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-plus-circle"></i> Add Movie</h2>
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
        <i class="fas fa-film"></i> Movie Details
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Movie Title *</label>
                    <input type="text" name="title" class="form-control"
                        placeholder="Enter movie title" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Poster Image</label>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Genre *</label>
                    <select name="genre" class="form-select" required>
                        <option value="">Select Genre</option>
                        <option value="Action">Action</option>
                        <option value="Comedy">Comedy</option>
                        <option value="Drama">Drama</option>
                        <option value="Horror">Horror</option>
                        <option value="Romance">Romance</option>
                        <option value="Thriller">Thriller</option>
                        <option value="Sci-Fi">Sci-Fi</option>
                        <option value="Animation">Animation</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Duration *</label>
                    <input type="text" name="duration" class="form-control"
                        placeholder="e.g. 2h 30min" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Language</label>
                    <select name="language" class="form-select">
                        <option value="Urdu">Urdu</option>
                        <option value="English">English</option>
                        <option value="Hindi">Hindi</option>
                        <option value="Punjabi">Punjabi</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select">
                        <option value="PG">PG</option>
                        <option value="PG-13">PG-13</option>
                        <option value="18+">18+</option>
                        <option value="G">G</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Release Date</label>
                    <input type="date" name="release_date" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Enter movie description"></textarea>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-plus"></i> Add Movie
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>