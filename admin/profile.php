<?php
require_once '../includes/header.php';
requireAdmin();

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
        }
    }
}
?>

<link href="../assets/css/admin.css" rel="stylesheet">

<div class="page-header">
    <h2><i class="fas fa-user-cog"></i> Profile</h2>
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
    <!-- Update Profile -->
    <div class="col-md-6 mb-4">
        <div class="profile-section">
            <div class="section-header">
                <i class="fas fa-user"></i> Update Profile
            </div>
            <div class="section-body">
                <form method="POST" action="" class="admin-form">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control"
                            value="<?php echo $user['full_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?php echo $user['email']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo $user['phone']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Update
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-md-6 mb-4">
        <div class="profile-section">
            <div class="section-header">
                <i class="fas fa-lock"></i> Change Password
            </div>
            <div class="section-body">
                <form method="POST" action="" class="admin-form">
                    <input type="hidden" name="action" value="change_password">

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password"
                            class="form-control" required>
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