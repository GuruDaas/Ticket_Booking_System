<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Movie Ticket Booking</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Global CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="../customer/index.php">
            <i class="fas fa-film"></i> CineBook
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" data-bs-target="#navMenu"
                style="border-color: rgba(255,255,255,0.2);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">

                <?php if (isLoggedIn() && isCustomer()): ?>
                <!-- Customer Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="../customer/index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../customer/movies.php">
                        <i class="fas fa-film"></i> Movies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../customer/my-bookings.php">
                        <i class="fas fa-ticket-alt"></i> My Bookings
                    </a>
                </li>

                <?php elseif (isLoggedIn() && isAdmin()): ?>
                <!-- Admin Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="../admin/index.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/movies.php">
                        <i class="fas fa-film"></i> Movies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/shows.php">
                        <i class="fas fa-clock"></i> Shows
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/bookings.php">
                        <i class="fas fa-ticket-alt"></i> Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/users.php">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>

                <?php else: ?>
                <!-- Guest Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="../customer/index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../customer/movies.php">
                        <i class="fas fa-film"></i> Movies
                    </a>
                </li>
                <?php endif; ?>

            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i>
                        <?php echo $_SESSION['full_name']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (isCustomer()): ?>
                        <li>
                            <a class="dropdown-item" href="../customer/profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../customer/my-bookings.php">
                                <i class="fas fa-ticket-alt"></i> My Bookings
                            </a>
                        </li>
                        <?php else: ?>
                        <li>
                            <a class="dropdown-item" href="../admin/profile.php">
                                <i class="fas fa-user"></i> Profile
                            </a>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="../auth/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>

                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="../auth/login.php">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <li class="nav-item ms-1">
                    <a class="nav-link btn-nav-register" href="../auth/register.php">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container my-4">