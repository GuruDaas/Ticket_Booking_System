<?php
require_once '../includes/header.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $movie_id = $_POST['movie_id'];
    $show_date = $_POST['show_date'];
    $show_time = $_POST['show_time'];

    if (empty($movie_id) || empty($show_date) || empty($show_time)) {
        $error = "All fields are required!";
    } else {
        $check = mysqli_query($conn,
            "SELECT id FROM shows
             WHERE movie_id = $movie_id
             AND show_date = '$show_date'
             AND show_time = '$show_time'");

        if (mysqli_num_rows($check) > 0) {
            $error = "This show already exists!";
        } else {
            $query = "INSERT INTO shows (movie_id, show_date, show_time)
                      VALUES ($movie_id, '$show_date', '$show_time')";
            if (mysqli_query($conn, $query)) {
                $success = "Show added successfully!";
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-plus-circle"></i> Add Show</h2>
    <a href="shows.php" class="btn btn-secondary btn-sm">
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
        <i class="fas fa-clock"></i> Show Details
    </div>
    <div class="card-body">
        <form method="POST" action="" class="admin-form">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Select Movie *</label>
                    <select name="movie_id" class="form-select" required>
                        <option value="">Choose Movie</option>
                        <?php
                        $movies = mysqli_query($conn, "SELECT * FROM movies WHERE status = 'active' ORDER BY title");
                        while ($m = mysqli_fetch_assoc($movies)):
                        ?>
                        <option value="<?php echo $m['id']; ?>">
                            <?php echo $m['title']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Show Date *</label>
                    <input type="date" name="show_date" class="form-control"
                        min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Show Time *</label>
                    <select name="show_time" class="form-select" required>
                        <option value="">Choose Time</option>
                        <option value="Morning 10:00 AM">Morning 10:00 AM</option>
                        <option value="Afternoon 1:00 PM">Afternoon 1:00 PM</option>
                        <option value="Evening 5:00 PM">Evening 5:00 PM</option>
                        <option value="Night 9:00 PM">Night 9:00 PM</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-plus"></i> Add Show
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>