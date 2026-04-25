<?php
require_once '../includes/header.php';
requireAdmin();

$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $normal_price = $_POST['normal_price'];
    $premium_price = $_POST['premium_price'];
    $vip_price = $_POST['vip_price'];

    mysqli_query($conn, "UPDATE seats SET price = $normal_price WHERE category = 'Normal'");
    mysqli_query($conn, "UPDATE seats SET price = $premium_price WHERE category = 'Premium'");
    mysqli_query($conn, "UPDATE seats SET price = $vip_price WHERE category = 'VIP'");
    $success = "Prices updated successfully!";
}

$normal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM seats WHERE category = 'Normal' LIMIT 1"));
$premium = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM seats WHERE category = 'Premium' LIMIT 1"));
$vip = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM seats WHERE category = 'VIP' LIMIT 1"));
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-chair"></i> Seats Management</h2>
</div>

<?php if (!empty($success)): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
</div>
<?php endif; ?>

<!-- Categories -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="seat-category-card bg-gradient-green">
            <div class="category-icon"><i class="fas fa-chair"></i></div>
            <div class="category-name">Normal</div>
            <div class="category-info">Rows A, B — 20 Seats</div>
            <div class="category-info">Rs. <?php echo number_format($normal['price']); ?> / seat</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="seat-category-card bg-gradient-blue">
            <div class="category-icon"><i class="fas fa-chair"></i></div>
            <div class="category-name">Premium</div>
            <div class="category-info">Rows C, D — 20 Seats</div>
            <div class="category-info">Rs. <?php echo number_format($premium['price']); ?> / seat</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="seat-category-card bg-gradient-orange">
            <div class="category-icon"><i class="fas fa-crown"></i></div>
            <div class="category-name">VIP</div>
            <div class="category-info">Rows E, F — 20 Seats</div>
            <div class="category-info">Rs. <?php echo number_format($vip['price']); ?> / seat</div>
        </div>
    </div>
</div>

<!-- Update Prices -->
<div class="admin-card mb-4">
    <div class="card-header">
        <i class="fas fa-money-bill-wave"></i> Update Prices
    </div>
    <div class="card-body">
        <form method="POST" action="" class="admin-form">
            <div class="row align-items-end">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Normal (Rs.)</label>
                    <input type="number" name="normal_price" class="form-control"
                        value="<?php echo $normal['price']; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Premium (Rs.)</label>
                    <input type="number" name="premium_price" class="form-control"
                        value="<?php echo $premium['price']; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">VIP (Rs.)</label>
                    <input type="number" name="vip_price" class="form-control"
                        value="<?php echo $vip['price']; ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Seat Layout -->
<div class="admin-card">
    <div class="card-header">
        <i class="fas fa-th"></i> Theater Layout
    </div>
    <div class="card-body">
        <div class="seat-preview">

            <div class="mb-3">
                <strong style="color:var(--text-light); font-size:0.85rem;">🎬 SCREEN</strong>
                <div style="background:linear-gradient(to right, #ddd, #999, #ddd);
                     height:4px; border-radius:50%; margin:8px auto 25px; width:60%;"></div>
            </div>

            <?php
            $seats = mysqli_query($conn, "SELECT * FROM seats ORDER BY row_name, seat_number");
            $current_row = '';

            while ($seat = mysqli_fetch_assoc($seats)):
                if ($seat['row_name'] != $current_row):
                    if ($current_row != '') echo '</div>';
                    $current_row = $seat['row_name'];
                    echo '<div class="mb-2">';
                    echo '<strong class="me-2" style="display:inline-block; width:20px; color:var(--text-light);">' . $seat['row_name'] . '</strong>';
                endif;

                $class = 'seat-normal';
                if ($seat['category'] == 'Premium') $class = 'seat-premium';
                if ($seat['category'] == 'VIP') $class = 'seat-vip';
            ?>
                <span class="seat-preview-badge <?php echo $class; ?>">
                    <?php echo $seat['row_name'] . $seat['seat_number']; ?>
                </span>
            <?php endwhile; ?>
            </div>

            <div class="mt-4" style="font-size:0.8rem;">
                <span class="me-3">
                    <span class="seat-preview-badge seat-normal">A1</span> Normal
                </span>
                <span class="me-3">
                    <span class="seat-preview-badge seat-premium">C1</span> Premium
                </span>
                <span>
                    <span class="seat-preview-badge seat-vip">E1</span> VIP
                </span>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>