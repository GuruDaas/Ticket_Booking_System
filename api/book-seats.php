<?php
// This file is kept for future use
// Currently booking is handled in process-payment.php
require_once '../config/db.php';
header('Content-Type: application/json');
echo json_encode(['message' => 'Use process-payment.php instead']);
?>