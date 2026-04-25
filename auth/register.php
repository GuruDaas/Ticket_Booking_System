<?php
require_once '../config/db.php';
require_once '../includes/session.php';

if (isLoggedIn()) {
    if (isAdmin()) redirect('../admin/index.php');
    else redirect('../customer/index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (full_name, email, phone, password, role) 
                      VALUES ('$full_name', '$email', '$phone', '$hashed_password', 'customer')";
            if (mysqli_query($conn, $query)) {
                $success = "Registration successful! Please login.";
            } else {
                $error = "Something went wrong! Try again.";
            }
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>
<link href="../assets/css/auth.css" rel="stylesheet">

<div class="auth-wrapper">
    <div class="card auth-card">
        <div class="card-body">

            <!-- Header -->
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3>Create Account</h3>
                <p>Join CineBook and start booking tickets</p>
            </div>

            <!-- Alerts -->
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

            <!-- Form -->
            <form method="POST" action="" class="auth-form">

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-user"></i> Full Name
                    </label>
                    <input type="text" name="full_name" class="form-control"
                        placeholder="Enter your full name"
                        value="<?php echo isset($full_name) ? $full_name : ''; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" name="email" class="form-control"
                        placeholder="Enter your email"
                        value="<?php echo isset($email) ? $email : ''; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-phone"></i> Phone Number
                    </label>
                    <input type="text" name="phone" class="form-control"
                        placeholder="03XX-XXXXXXX"
                        value="<?php echo isset($phone) ? $phone : ''; ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Minimum 6 characters" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Confirm Password
                    </label>
                    <input type="password" name="confirm_password" class="form-control"
                        placeholder="Re-enter password" required>
                </div>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>

            </form>

            <!-- Footer -->
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>