<?php
require_once '../includes/header.php';
requireCustomer();

$error = '';
$success = '';

$user = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM users WHERE id = " . $_SESSION['user_id']));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'update_profile') {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        $check = mysqli_query($conn,
            "SELECT id FROM users WHERE email = '$email' AND id != " . $_SESSION['user_id']);
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists!";
        } else {
            mysqli_query($conn, "UPDATE users SET
                full_name = '$full_name', email = '$email', phone = '$phone'
                WHERE id = " . $_SESSION['user_id']);
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $success = "Profile updated!";
            $user = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT * FROM users WHERE id = " . $_SESSION['user_id']));
        }
    }

    if ($action == 'change_password') {
        $current = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];

        if (!password_verify($current, $user['password'])) {
            $error = "Current password is wrong!";
        } elseif (strlen($new_pass) < 6) {
            $error = "Password must be at least 6 characters!";
        } elseif ($new_pass != $confirm) {
            $error = "Passwords do not match!";
        } else {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            mysqli_query($conn,
                "UPDATE users SET password = '$hashed' WHERE id = " . $_SESSION['user_id']);
            $success = "Password changed!";
            $user = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT * FROM users WHERE id = " . $_SESSION['user_id']));
        }
    }
}

$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as c FROM bookings WHERE user_id = " . $_SESSION['user_id']))['c'];
$total_spent = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(total_amount), 0) as t FROM bookings
     WHERE user_id = " . $_SESSION['user_id'] . " AND booking_status = 'confirmed'"))['t'];
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<div class="section-heading">
    <i class="fas fa-user"></i> My Profile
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

<div class="row">
    <!-- Info Card -->
    <div class="col-md-4 mb-4">
        <div class="profile-info-card">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h4><?php echo $user['full_name']; ?></h4>
            <p class="profile-email"><?php echo $user['email']; ?></p>
            <p class="profile-phone">
                <i class="fas fa-phone" style="font-size:0.75rem;"></i>
                <?php echo $user['phone']; ?>
            </p>

            <div class="profile-stats">
                <div class="profile-stat">
                    <h5><?php echo $total_bookings; ?></h5>
                    <small>Bookings</small>
                </div>
                <div class="profile-stat">
                    <h5>Rs.<?php echo number_format($total_spent); ?></h5>
                    <small>Spent</small>
                </div>
            </div>

            <p class="profile-member">
                Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
            </p>
        </div>
    </div>

    <!-- Forms -->
    <div class="col-md-8">
        <!-- Update Profile -->
        <div class="profile-form-card">
            <div class="profile-form-header">
                <i class="fas fa-edit"></i> Update Profile
            </div>
            <div class="profile-form-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">Full Name</label>
                            <input type="text" name="full_name" class="form-control"
                                value="<?php echo $user['full_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="<?php echo $user['email']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?php echo $user['phone']; ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Update
                    </button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="profile-form-card">
            <div class="profile-form-header">
                <i class="fas fa-lock"></i> Change Password
            </div>
            <div class="profile-form-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="change_password">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">Current</label>
                            <input type="password" name="current_password"
                                class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">New</label>
                            <input type="password" name="new_password"
                                class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label" style="font-size:0.82rem; font-weight:500;">Confirm</label>
                            <input type="password" name="confirm_password"
                                class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-key"></i> Change
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>