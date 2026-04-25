<?php
session_start();

// Login check function
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Admin check function
function isAdmin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] == 'admin');
}

// Customer check function
function isCustomer() {
    return (isset($_SESSION['role']) && $_SESSION['role'] == 'customer');
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Login require - agar login nahi toh login page pe jao
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('../auth/login.php');
    }
}

// Admin require - agar admin nahi toh login pe jao
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        redirect('../auth/login.php');
    }
}

// Customer require
function requireCustomer() {
    if (!isLoggedIn() || !isCustomer()) {
        redirect('../auth/login.php');
    }
}
?>