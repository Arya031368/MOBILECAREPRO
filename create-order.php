<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Please submit from checkout page.'); }
require_login();
$total = filter_input(INPUT_POST, 'total', FILTER_VALIDATE_FLOAT);
$payment = trim($_POST['payment'] ?? '');
if ($total === false || $total === null || $total < 0 || !in_array($payment, ['COD','UPI','Credit Card'], true)) { http_response_code(400); exit('Please provide a valid total and payment method.'); }
$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('INSERT INTO orders (user_id, total, payment_method) VALUES (?, ?, ?)');
$stmt->bind_param('ids', $user_id, $total, $payment);
if ($stmt->execute()) { header('Location: ../frontend/dashboard.php?order=success'); exit; }
http_response_code(500); echo 'Unable to place your order. Please try again.';
?>