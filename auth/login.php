<?php
require_once '../config/db.php';
require_once '../includes/session.php';

if (isLoggedIn()) {
    if (isAdmin()) redirect('../admin/index.php');
    else redirect('../customer/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                if ($user['status'] == 'blocked') {
                    $error = "Your account is blocked! Contact admin.";
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] == 'admin') redirect('../admin/index.php');
                    else redirect('../customer/index.php');
                }
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Email not found!";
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
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h3>Welcome Back</h3>
                <p>Login to your CineBook account</p>
            </div>

            <!-- Alert -->
            <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="" class="auth-form">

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
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

            </form>

            <!-- Footer -->
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>