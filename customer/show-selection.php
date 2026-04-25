<?php
require_once '../includes/header.php';
requireCustomer();

$movie_id = isset($_GET['movie_id']) ? $_GET['movie_id'] : 0;
$movie = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM movies WHERE id = $movie_id AND status = 'active'"));
if (!$movie) redirect('movies.php');
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<div class="section-heading">
    <i class="fas fa-clock"></i> Select Show
</div>
<p style="font-size:0.88rem; color:var(--text-light); margin-top:-15px; margin-bottom:20px;">
    Movie: <strong style="color:var(--text);"><?php echo $movie['title']; ?></strong>
</p>

<!-- Date Selection -->
<div class="selection-card">
    <h5><i class="fas fa-calendar"></i> Select Date</h5>
    <div class="date-list">
        <?php for ($i = 0; $i < 7; $i++):
            $date = date('Y-m-d', strtotime("+$i days"));
        ?>
        <div class="date-card" data-date="<?php echo $date; ?>"
             onclick="selectDate(this, '<?php echo $date; ?>')">
            <div class="day-name"><?php echo date('D', strtotime($date)); ?></div>
            <div class="day-num"><?php echo date('d', strtotime($date)); ?></div>
            <div class="month-name"><?php echo date('M', strtotime($date)); ?></div>
        </div>
        <?php endfor; ?>
    </div>
</div>

<!-- Shows -->
<div class="selection-card">
    <h5><i class="fas fa-film"></i> Available Shows</h5>
    <div id="showsContainer">
        <p style="text-align:center; color:var(--text-light); font-size:0.88rem;">
            Please select a date first
        </p>
    </div>
</div>

<script>
let movieId = <?php echo $movie_id; ?>;

function selectDate(el, date) {
    document.querySelectorAll('.date-card').forEach(d => d.classList.remove('selected'));
    el.classList.add('selected');
    loadShows(date);
}

function loadShows(date) {
    fetch('../api/get-shows.php?movie_id=' + movieId + '&date=' + date)
        .then(r => r.json())
        .then(data => {
            let container = document.getElementById('showsContainer');

            if (data.length === 0) {
                container.innerHTML = '<p style="text-align:center; color:var(--text-light); font-size:0.88rem;">No shows available for this date</p>';
                return;
            }

            let html = '<div class="row">';
            data.forEach(show => {
                html += `
                    <div class="col-md-3 col-6 mb-3">
                        <a href="seat-selection.php?show_id=${show.id}" class="show-time-card">
                            <i class="fas fa-clock"></i>
                            <span>${show.show_time}</span>
                        </a>
                    </div>`;
            });
            html += '</div>';
            container.innerHTML = html;
        });
}
</script>

<?php require_once '../includes/footer.php'; ?>