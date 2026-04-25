<?php
require_once '../config/db.php';

header('Content-Type: application/json');

$movie_id = isset($_GET['movie_id']) ? $_GET['movie_id'] : 0;
$date = isset($_GET['date']) ? $_GET['date'] : '';

$query = "SELECT * FROM shows 
          WHERE movie_id = $movie_id 
          AND show_date = '$date' 
          AND status = 'active'
          ORDER BY show_time ASC";

$result = mysqli_query($conn, $query);
$shows = [];

while ($row = mysqli_fetch_assoc($result)) {
    $shows[] = $row;
}

echo json_encode($shows);
?>